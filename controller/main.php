<?php
/**
 * Twig Converter. An extension for the phpBB Forum Software package.
 * @copyright (c) 2017, kasimi, https://kasimi.net
 * @license GNU General Public License, version 2 (GPL-2.0)
 * Modified for phpBB 4 by bennybernaer, 2026-12-09.
 */
namespace kasimi\twigconverter\controller;

use phpbb\exception\http_exception;
use phpbb\extension\manager;
use phpbb\filesystem\filesystem;
use phpbb\language\language;
use phpbb\request\request_interface;
use phpbb\symfony_request;
use phpbb\template\template;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Twig\Lexer;
use Twig\Source;

class main
{
	public function __construct(
		protected request_interface $request,
		protected symfony_request $symfony_request,
		protected template $template,
		protected Lexer $lexer,
		protected language $language,
		protected manager $ext_manager,
		protected filesystem $filesystem,
		protected string $root_path,
		protected string $ext_name
	)
	{
	}

	public function convert($u_action)
	{
		$this->language->add_lang('common', $this->ext_name);
		$available_extensions = $this->available_extensions();
		$available_styles = $this->available_styles();
		add_form_key($this->ext_name);

		if ($this->request->is_set_post('submit'))
		{
			if (!check_form_key($this->ext_name))
			{
				trigger_error('FORM_INVALID');
			}
			$name = $this->request->variable('name', '', true);
			try
			{
				if (in_array($name, $available_extensions, true))
				{
					$this->run($name, $this->get_extension_template_files($name));
				}
				else if (in_array($name, $available_styles, true))
				{
					$this->run($name, $this->get_style_template_files($name));
				}
				else
				{
					throw new http_exception(400, 'TWIGCONVERTER_ERROR_SELECTION');
				}
			}
			catch (http_exception $e)
			{
				$this->template->assign_var('ERROR', $this->language->lang_array($e->getMessage(), $e->get_parameters()));
			}
			catch (\Exception $e)
			{
				$this->template->assign_var('ERROR', $e->getMessage());
			}
		}
		foreach ($available_extensions as $ext_name)
		{
			$this->template->assign_block_vars('ext', ['NAME' => $ext_name]);
		}
		foreach ($available_styles as $style_name)
		{
			$this->template->assign_block_vars('style', ['NAME' => $style_name]);
		}
		$this->template->assign_var('U_ACTION', $u_action);
	}

	protected function available_extensions()
	{
		return array_keys($this->ext_manager->all_available());
	}

	protected function available_styles()
	{
		$styles = [];
		$styles_path = $this->root_path . 'styles/';
		if (!is_dir($styles_path) || !is_readable($styles_path))
		{
			return $styles;
		}
		$iterator = new \FilesystemIterator($styles_path, \FilesystemIterator::SKIP_DOTS);
		foreach ($iterator as $file)
		{
			if (!$file->isDir())
			{
				continue;
			}
			$style_path = $file->getPathname();
			$is_legacy_style = is_file($style_path . '/style.cfg');
			$is_composer_style = false;
			$composer_file = $style_path . '/composer.json';
			if (is_file($composer_file))
			{
				$contents = @file_get_contents($composer_file);
				$composer = $contents === false ? null : json_decode($contents, true);
				$is_composer_style = is_array($composer) && ($composer['type'] ?? null) === 'phpbb-style';
			}
			if ($is_legacy_style || $is_composer_style)
			{
				$styles[] = $file->getFilename();
			}
		}
		sort($styles, SORT_NATURAL | SORT_FLAG_CASE);
		return $styles;
	}

	protected function get_extension_template_files($ext_name)
	{
		$path = $this->ext_manager->get_extension_path($ext_name, true);
		$template_files = $this->ext_manager->get_finder(true)
			->extension_suffix('.html')
			->find_from_extension($ext_name, $path);
		$email_files = $this->ext_manager->get_finder(true)
			->extension_directory('email/')
			->extension_suffix('.txt')
			->find_from_extension($ext_name, $path);
		return array_merge(array_keys($template_files), array_keys($email_files));
	}

	protected function get_style_template_files($style_name)
	{
		$template_files = $this->ext_manager->get_finder(true)
			->core_suffix('.html')
			->find_from_paths(['/' => $this->root_path . 'styles/' . $style_name]);
		$filenames = [];
		foreach ($template_files as $template_file)
		{
			if ($template_file['filename'] === 'bbcode.html')
			{
				continue;
			}
			$filenames[] = 'styles/' . $style_name . '/' . $template_file['named_path'];
		}
		return $filenames;
	}

	protected function run($name, array $template_files)
	{
		if (!$template_files)
		{
			throw new http_exception(400, 'TWIGCONVERTER_ERROR_NO_TEMPLATE_FILES');
		}
		$template_contents = $this->convert_files($template_files);
		$directory = $this->root_path . 'store/';
		if (!$this->filesystem->is_writable($directory))
		{
			throw new http_exception(400, 'TWIGCONVERTER_ERROR_WRITEABLE');
		}
		// Use a private, unique temporary file rather than a predictable shared archive.
		$filename = @tempnam($directory, 'twigconverter_');
		if ($filename === false || realpath(dirname($filename)) !== realpath($directory))
		{
			if ($filename !== false)
			{
				@unlink($filename);
			}
			throw new http_exception(400, 'TWIGCONVERTER_ERROR_WRITEABLE');
		}
		$download_name = preg_replace('/[^a-zA-Z0-9._-]/', '_', $name) . '_twig_templates.zip';
		try
		{
			$this->make_zip($filename, $template_contents);
			$this->download($filename, $download_name);
		}
		finally
		{
			@unlink($filename);
		}
		exit_handler();
	}

	protected function convert_files(array $filenames)
	{
		$converted_syntax = [];
		foreach ($filenames as $filename)
		{
			// Reject absolute paths and traversal in both the source and archive entry.
			$entry = str_replace('\\', '/', $filename);
			if ($entry === '' || $entry[0] === '/' || preg_match('/^[a-zA-Z]:/', $entry) || in_array('..', explode('/', $entry), true))
			{
				throw new http_exception(400, 'TWIGCONVERTER_ERROR_READ', [$filename]);
			}
			$root = realpath($this->root_path);
			$path = realpath($this->root_path . $filename);
			if ($root === false || $path === false || !str_starts_with($path, $root . DIRECTORY_SEPARATOR) || !is_file($path))
			{
				throw new http_exception(400, 'TWIGCONVERTER_ERROR_READ', [$filename]);
			}
			$contents = @file_get_contents($path);
			if ($contents === false)
			{
				throw new http_exception(400, 'TWIGCONVERTER_ERROR_READ', [$filename]);
			}
			$source = $this->lexer->tokenize(new Source($contents, $filename))->getSourceContext();
			$converted_syntax[$entry] = $source->getCode();
		}
		return $converted_syntax;
	}

	protected function make_zip($filename, array $file_contents)
	{
		$zip = new \ZipArchive();
		$error_code = $zip->open($filename, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
		if ($error_code !== true)
		{
			throw new http_exception(400, 'TWIGCONVERTER_ERROR_ZIP', [$error_code]);
		}
		try
		{
			foreach ($file_contents as $entry => $contents)
			{
				if (!$zip->addFromString($entry, $contents))
				{
					throw new http_exception(400, 'TWIGCONVERTER_ERROR_ZIP_WRITE');
				}
			}
		}
		catch (\Throwable $e)
		{
			@$zip->close();
			throw $e;
		}
		if (!@$zip->close())
		{
			throw new http_exception(400, 'TWIGCONVERTER_ERROR_ZIP_WRITE');
		}
	}

	protected function download($filename, $download_name)
	{
		clearstatcache(true, $filename);
		$response = new BinaryFileResponse($filename);
		$response->headers->set('Content-Type', 'application/zip');
		$response->setPrivate();
		return $response
			->setContentDisposition(ResponseHeaderBag::DISPOSITION_ATTACHMENT, $download_name)
			->prepare($this->symfony_request)
			->send();
	}
}
