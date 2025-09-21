<?php
/**
*
* @package phpBB Extension - Header Banner
* @copyright (c) 2015 HiFiKabin
* @license http://opensource.org/licenses/gpl-2.0.php GNU General Public License v2
*
*/

namespace hifikabin\headerbanner\acp;

class headerbanner_module
{
        const DESKTOP_RELATIVE_PATH = 'ext/hifikabin/headerbanner/styles/prosilver/theme/images/desktop';
        const MOBILE_RELATIVE_PATH = 'ext/hifikabin/headerbanner/styles/prosilver/theme/images/mobile';
        const DESKTOP_PUBLIC_PATH = '/ext/hifikabin/headerbanner/styles/prosilver/theme/images/desktop/';
        const MOBILE_PUBLIC_PATH = '/ext/hifikabin/headerbanner/styles/prosilver/theme/images/mobile/';
        const MAX_FILESIZE = 5242880; // 5MB

        /** @var array */
        protected $allowed_extensions = array('jpg', 'jpeg', 'png', 'webp');

        /** @var array */
        protected $allowed_mime_types = array('image/jpeg', 'image/pjpeg', 'image/jpg', 'image/png', 'image/x-png', 'image/webp');

        /** @var string */
        var $page_title;

        /** @var string */
        var $tpl_name;

        /** @var string */
        public $u_action;

        /** @var \phpbb\language\language */
        protected $language;

        public function main($id, $mode)
        {
                global $user, $template, $request, $config, $phpbb_log, $language, $phpbb_container, $phpbb_root_path, $auth;

                if (!$auth->acl_get('a_'))
                {
                        trigger_error($user->lang('NOT_AUTHORISED'), E_USER_WARNING);
                }

                $this->tpl_name                 = 'acp_headerbanner_config';
                $this->page_title               = $user->lang('HEADERBANNER_CONFIG');
                $this->language                 = $language;

                $this->language->add_lang('common', 'hifikabin/headerbanner');

                add_form_key('acp_headerbanner_config');

                /** @var \phpbb\filesystem\filesystem_interface $filesystem */
                $filesystem = $phpbb_container->get('filesystem');

                $desktop_path = $phpbb_root_path . self::DESKTOP_RELATIVE_PATH;
                $mobile_path = $phpbb_root_path . self::MOBILE_RELATIVE_PATH;

                $this->ensure_directory($filesystem, $desktop_path);
                $this->ensure_directory($filesystem, $mobile_path);

                $desktop_files = $this->get_banner_files($desktop_path);
                $mobile_files = $this->get_banner_files($mobile_path);

                $submit = $request->is_set_post('submit');
                $upload_desktop = $request->is_set_post('upload_desktop');
                $upload_mobile = $request->is_set_post('upload_mobile');
                $delete_desktop = $request->is_set_post('delete_desktop');
                $delete_mobile = $request->is_set_post('delete_mobile');

                $has_action = $submit || $upload_desktop || $upload_mobile || $delete_desktop || $delete_mobile;

                if ($has_action && !$request->is_set_post('confirm') && !$request->is_set_post('cancel'))
                {
                        if (!check_form_key('acp_headerbanner_config'))
                        {
                                trigger_error('FORM_INVALID');
                        }
                }

                if ($upload_desktop)
                {
                        $this->process_upload('headerbanner_desktop_file', 'headerbanner_desktop_upload', self::DESKTOP_RELATIVE_PATH, 'HEADERBANNER_UPLOAD_SUCCESS_DESKTOP');
                }

                if ($upload_mobile)
                {
                        $this->process_upload('headerbanner_mobile_file', 'headerbanner_mobile_upload', self::MOBILE_RELATIVE_PATH, 'HEADERBANNER_UPLOAD_SUCCESS_MOBILE');
                }

                if ($delete_desktop)
                {
                        if ($this->process_delete(
                                $request->variable('headerbanner_desktop_file', ''),
                                $desktop_files,
                                self::DESKTOP_RELATIVE_PATH,
                                'headerbanner_desktop_file',
                                'HEADERBANNER_DELETE_CONFIRM_DESKTOP',
                                'HEADERBANNER_DELETE_SUCCESS_DESKTOP',
                                array('delete_desktop' => 1)
                        ))
                        {
                                return;
                        }

                        $desktop_files = $this->get_banner_files($desktop_path);
                }

                if ($delete_mobile)
                {
                        if ($this->process_delete(
                                $request->variable('headerbanner_mobile_file', ''),
                                $mobile_files,
                                self::MOBILE_RELATIVE_PATH,
                                'headerbanner_mobile_file',
                                'HEADERBANNER_DELETE_CONFIRM_MOBILE',
                                'HEADERBANNER_DELETE_SUCCESS_MOBILE',
                                array('delete_mobile' => 1)
                        ))
                        {
                                return;
                        }

                        $mobile_files = $this->get_banner_files($mobile_path);
                }

                if ($submit)
                {
                        $desktop_selection = $this->validate_file_selection($request->variable('headerbanner_desktop_file', ''), $desktop_files);
                        $mobile_selection = $this->validate_file_selection($request->variable('headerbanner_mobile_file', ''), $mobile_files);

                        $config->set('headerbanner_desktop_file', $desktop_selection);
                        $config->set('headerbanner_mobile_file', $mobile_selection);
                        $config->set('headerbanner_destination', $request->variable('headerbanner_destination', ''));
                        $config->set('headerbanner_destination_name', $request->variable('headerbanner_destination_name', ''));
                        $config->set('headerbanner_url', $request->variable('headerbanner_url', ''));
                        $config->set('headerbanner_open', $request->variable('headerbanner_open', ''));
                        $config->set('headerbanner', $request->variable('headerbanner', ''));
                        $config->set('headerbanner_responsive', $request->variable('headerbanner_responsive', ''));
                        $config->set('headerbanner_logo', $request->variable('headerbanner_logo', ''));
                        $config->set('headerbanner_responsive_size', $request->variable('headerbanner_responsive_size', 0));
                        $config->set('headerbanner_select', $request->variable('headerbanner_select', 0));
                        $config->set('headerbanner_mobile', $request->variable('headerbanner_mobile', 0));
                        $config->set('headerbanner_background', $request->variable('headerbanner_background', 0));
                        $config->set('headerbanner_corner', $request->variable('headerbanner_corner', 0));
                        $config->set('headerbanner_size', $request->variable('headerbanner_size', 0));
                        $config->set('headerbanner_search', $request->variable('headerbanner_search', 0));

                        $phpbb_log->add('admin', $user->data['user_id'], $user->ip, 'ACP_HEADERBANNER_SAVED');
                        trigger_error($user->lang('HEADERBANNER_SAVED') . adm_back_link($this->u_action));
                }

                foreach ($desktop_files as $file)
                {
                        $template->assign_block_vars('desktop_files', array(
                                'VALUE' => $file,
                                'LABEL' => $file,
                                'SELECTED' => ($file === $config['headerbanner_desktop_file']),
                        ));
                }

                foreach ($mobile_files as $file)
                {
                        $template->assign_block_vars('mobile_files', array(
                                'VALUE' => $file,
                                'LABEL' => $file,
                                'SELECTED' => ($file === $config['headerbanner_mobile_file']),
                        ));
                }

                $allowed_extensions_list = implode(', ', array_map('strtoupper', $this->allowed_extensions));
                $accept_attribute = implode(',', array_map(function ($extension) {
                        return '.' . $extension;
                }, $this->allowed_extensions));

                $template->assign_vars(array(
                        'HEADERBANNER'                                          => $config['headerbanner'],
                        'HEADERBANNER_DESTINATION'                      => $config['headerbanner_destination'],
                        'HEADERBANNER_DESTINATION_NAME'         => $config['headerbanner_destination_name'],
                        'HEADERBANNER_URL'                                      => $config['headerbanner_url'],
                        'HEADERBANNER_OPEN'                                     => $config['headerbanner_open'],
                        'HEADERBANNER_RESPONSIVE'                       => $config['headerbanner_responsive'],
                        'HEADERBANNER_LOGO'                                     => $config['headerbanner_logo'],
                        'HEADERBANNER_RESPONSIVE_SIZE'          => $config['headerbanner_responsive_size'],
                        'HEADERBANNER_SELECT'                           => $config['headerbanner_select'],
                        'HEADERBANNER_MOBILE'                           => $config['headerbanner_mobile'],
                        'HEADERBANNER_BACKGROUND'                       => $config['headerbanner_background'],
                        'HEADERBANNER_CORNER'                           => $config['headerbanner_corner'],
                        'HEADERBANNER_SIZE'                                     => $config['headerbanner_size'],
                        'HEADERBANNER_SEARCH'                           => $config['headerbanner_search'],
                        'HEADERBANNER_DESKTOP_FILE_SELECTED'   => $config['headerbanner_desktop_file'],
                        'HEADERBANNER_MOBILE_FILE_SELECTED'    => $config['headerbanner_mobile_file'],
                        'HEADERBANNER_DESKTOP_PREVIEW'         => $this->build_preview_path(self::DESKTOP_RELATIVE_PATH, $config['headerbanner_desktop_file']),
                        'HEADERBANNER_MOBILE_PREVIEW'          => $this->build_preview_path(self::MOBILE_RELATIVE_PATH, $config['headerbanner_mobile_file']),
                        'HEADERBANNER_ALLOWED_EXTENSIONS_TEXT' => $allowed_extensions_list,
                        'HEADERBANNER_MAX_FILESIZE_MB'         => (int) round(self::MAX_FILESIZE / 1048576),
                        'HEADERBANNER_UPLOAD_ACCEPT'           => $accept_attribute,
                        'U_ACTION'                                              => $this->u_action,
                ));
        }

        /**
        * Ensure banner directory exists.
        */
        protected function ensure_directory(\phpbb\filesystem\filesystem_interface $filesystem, $absolute_path)
        {
                $absolute_path = rtrim($absolute_path, '/');

                if (!is_dir($absolute_path))
                {
                        try
                        {
                                $filesystem->mkdir($absolute_path, 0755);
                        }
                        catch (\phpbb\filesystem\exception\filesystem_exception $e)
                        {
                                trigger_error($this->language->lang('HEADERBANNER_CANNOT_CREATE_DIRECTORY', $absolute_path) . adm_back_link($this->u_action), E_USER_WARNING);
                        }
                }
        }

        /**
        * Return a sorted list of banner files for a directory.
        */
        protected function get_banner_files($absolute_path)
        {
                $files = array();

                if (!is_dir($absolute_path))
                {
                        return $files;
                }

                try
                {
                        $iterator = new \FilesystemIterator($absolute_path, \FilesystemIterator::SKIP_DOTS);
                        foreach ($iterator as $fileinfo)
                        {
                                if ($fileinfo->isFile())
                                {
                                        $extension = strtolower($fileinfo->getExtension());
                                        if (in_array($extension, $this->allowed_extensions, true))
                                        {
                                                $files[] = $fileinfo->getFilename();
                                        }
                                }
                        }
                }
                catch (\UnexpectedValueException $e)
                {
                        return $files;
                }

                sort($files, SORT_NATURAL | SORT_FLAG_CASE);

                return $files;
        }

        /**
        * Validate selected filename exists within allowed files.
        */
        protected function validate_file_selection($value, array $available)
        {
                $value = trim($value);
                $value = utf8_basename($value);

                if ($value === '' || !in_array($value, $available, true))
                {
                        return '';
                }

                return $value;
        }

        /**
        * Process banner upload for a given target.
        */
protected function process_upload($config_key, $upload_field, $relative_path, $success_lang_key)
{
global $config, $phpbb_container, $phpbb_root_path, $request, $auth, $user;

if (!$auth->acl_get('a_'))
{
trigger_error($user->lang('NOT_AUTHORISED'), E_USER_WARNING);
}

                $upload_ary = $request->file($upload_field);

                if (empty($upload_ary) || empty($upload_ary['name']))
                {
                        $this->trigger_upload_error(array($this->language->lang('HEADERBANNER_UPLOAD_NO_FILE')));
                }

                /** @var \phpbb\filesystem\filesystem_interface $filesystem */
                $filesystem = $phpbb_container->get('filesystem');
                $absolute_path = $phpbb_root_path . $relative_path;
                $this->ensure_directory($filesystem, $absolute_path);

                /** @var \phpbb\files\upload $upload */
                $upload = $phpbb_container->get('files.upload');
                $upload->reset_vars();
                $upload->set_error_prefix('HEADERBANNER_UPLOAD_');
                $upload->set_allowed_extensions($this->allowed_extensions);
                $upload->set_max_filesize(self::MAX_FILESIZE);

                /** @var \phpbb\files\filespec|bool $file */
                $file = $upload->handle_upload('files.types.form', $upload_field);

                if ($file === false)
                {
                        $this->trigger_upload_error(array($this->language->lang('HEADERBANNER_UPLOAD_GENERAL_ERROR')));
                }

                if (count($file->error))
                {
                        $this->trigger_upload_error($file->error);
                }

                $mimetype = $file->get_mimetype($file->get('filename'));
                if (!in_array($mimetype, $this->allowed_mime_types, true))
                {
                        $file->set_error($this->language->lang('HEADERBANNER_UPLOAD_INVALID_MIME', $mimetype));
                        $this->trigger_upload_error($file->error);
                }

                $final_name = $this->generate_unique_filename($file->get('realname'), $absolute_path);
                $upload_ary['name'] = $final_name;
                $file->set_upload_ary($upload_ary);

                $result = $file->move_file($relative_path, false, false);

                if (!$result || count($file->error))
                {
                        $this->trigger_upload_error($file->error);
                }

                $config->set($config_key, $final_name);

trigger_error($this->language->lang($success_lang_key, $final_name) . adm_back_link($this->u_action));
}

        /**
        * Process deletion of a banner file and handle confirmation.
        */
        protected function process_delete($requested_value, array $available_files, $relative_path, $field_name, $confirm_lang_key, $success_lang_key, array $hidden_fields)
        {
                global $config, $phpbb_root_path, $auth, $user;

                if (!$auth->acl_get('a_'))
                {
                        trigger_error($user->lang('NOT_AUTHORISED'), E_USER_WARNING);
                }

                $filename = $this->validate_file_selection($requested_value, $available_files);

                if ($filename === '')
                {
                        trigger_error($this->language->lang('HEADERBANNER_DELETE_NO_SELECTION') . adm_back_link($this->u_action), E_USER_WARNING);
                }

                $absolute_path = $phpbb_root_path . $relative_path . '/' . $filename;

                if (!is_file($absolute_path))
                {
                        trigger_error($this->language->lang('HEADERBANNER_DELETE_FILE_NOT_FOUND', $filename) . adm_back_link($this->u_action), E_USER_WARNING);
                }

                $hidden_fields = array_merge($hidden_fields, array(
                        $field_name => $filename,
                ));

                if (!confirm_box(true))
                {
                        confirm_box(false, $this->language->lang($confirm_lang_key, $filename), build_hidden_fields($hidden_fields));
                        return true;
                }

                if (!@unlink($absolute_path))
                {
                        trigger_error($this->language->lang('HEADERBANNER_DELETE_ERROR', $filename) . adm_back_link($this->u_action), E_USER_WARNING);
                }

                if (isset($config[$field_name]) && $config[$field_name] === $filename)
                {
                        $config->set($field_name, '');
                }

                trigger_error($this->language->lang($success_lang_key, $filename) . adm_back_link($this->u_action));
        }

        /**
        * Generate a unique and sanitised filename for uploaded banners.
        */
        protected function generate_unique_filename($filename, $absolute_path)
        {
                $sanitised = $this->sanitize_filename($filename);
                $info = pathinfo($sanitised);
                $basename = isset($info['filename']) ? $info['filename'] : $sanitised;
                $extension = isset($info['extension']) ? strtolower($info['extension']) : '';
                $candidate = $sanitised;
                $counter = 1;

                while (is_file($absolute_path . '/' . $candidate))
                {
                        $candidate = $this->build_incremented_filename($basename, $extension, $counter++);
                }

                return $candidate;
        }

        /**
        * Sanitize file names, preserving extension.
        */
        protected function sanitize_filename($filename)
        {
                $info = pathinfo($filename);
                $extension = isset($info['extension']) ? strtolower($info['extension']) : '';
                $basename = isset($info['filename']) ? $info['filename'] : '';
                $basename = strtolower($basename);
                $basename = preg_replace('/[^a-z0-9_-]+/u', '-', $basename);
                $basename = trim($basename, '-_');

                if ($basename === '')
                {
                        $basename = 'banner';
                }

                return $extension ? $basename . '.' . $extension : $basename;
        }

        /**
        * Build incremented filename while keeping extension intact.
        */
        protected function build_incremented_filename($basename, $extension, $counter)
        {
                $name = $basename . '-' . $counter;

                return $extension ? $name . '.' . $extension : $name;
        }

        /**
        * Build preview path for ACP usage.
        */
        protected function build_preview_path($relative_path, $filename)
        {
                if (empty($filename))
                {
                        return '';
                }

                return '../' . $relative_path . '/' . rawurlencode($filename);
        }

        /**
        * Trigger an upload error within the ACP.
        */
        protected function trigger_upload_error(array $errors)
        {
                $errors = array_filter($errors);

                if (empty($errors))
                {
                        $errors = array($this->language->lang('HEADERBANNER_UPLOAD_GENERAL_ERROR'));
                }

                $message = implode('<br />', $errors);

                trigger_error($message . adm_back_link($this->u_action), E_USER_WARNING);
        }
}
