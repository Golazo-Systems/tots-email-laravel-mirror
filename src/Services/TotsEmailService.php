<?php

namespace Tots\Email\Services;

interface TotsEmailService
{
    /**
     * Send an email
     * 
     * @param string $email
     * @param string $template
     * @param array $params
     * @param array $files Format: [['name' => 'filename.pdf', 'path' => '/path/to/file.pdf']] or [['name' => 'filename.pdf', 'content' => '...']] or [\SplFileInfo]
     * @return mixed
     */
    public function send($email, $template, $params = [], $files = []);

    /**
     * Send an email
     * 
     * @param string $email
     * @param string $subject
     * @param string $html
     * @param array $params
     * @param string $plainText
     * @return mixed
     */
    public function sendRaw($email, $subject, $html, $params = [], $plainText = '');
}
