<?php
class Louis_Mail extends Zend_Controller_Plugin_Abstract
{

	public function __construct()
	{
		return $this;
	}

	public function send($_smtp, $_ssl, $_username, $_password, $_port, $from, $from_name, $to, $subject, $message, $options)
	{
		$smtpHost = $_smtp;
		$smtpConf = array(
			'auth' => 'login',
			'ssl' => $_ssl,
			'port' => $_port,
			'username' => $_username,
			'password' => $_password
		);

		$connmail = new Zend_Mail_Transport_Smtp($smtpHost, $smtpConf);
		Zend_Mail::setDefaultTransport($connmail);
		$mail = new Zend_Mail('UTF-8');

		//$at = new Zend_Mime_Part("EmailMarketingYearEnd/Cac_diem_tham_quan_du_lich_xuan_tan_suu.jpg");
		//$at->type        = 'image/jpg';
		//$at->disposition = Zend_Mime::DISPOSITION_INLINE;
		//$at->encoding    = Zend_Mime::ENCODING_BASE64;
		//$at->filename    = 'Cac_diem_tham_quan_du_lich_xuan_tan_suu.jpg';
		//$mail->addAttachment($at);

		$mail->setBodyHtml($message);
		$mail->setFrom($from, $from_name);
		$mail->addTo($to);

		//check cc
		$cc = $this->get_array_value($options, "cc");
		if ($cc) {
			foreach ($cc as $emailCC) {
				$mail->addCc(trim($emailCC));
			}
		}

		$bcc = $this->get_array_value($options, "bcc");
		if ($bcc) {
			foreach ($bcc as $emailBCC) {
				$mail->addBcc(trim($emailBCC));
			}
		}

		$reply = $this->get_array_value($options, "reply");
		if ($reply) {
			$mail->setReplyTo($reply);
		}

		$mail->setSubject($subject);


		$sent = true;

		try {
			$mail->send($connmail);
		} catch (Zend_Mail_Transport_Exception $e) {
			$sent = false;
		}
		return $sent;
	}


	function parseEmailList($input)
	{
		$result = [];
		$emails = explode(',', $input);
		foreach ($emails as $email) {
			$parts = explode('|', $email);
			if (count($parts) == 2) {
				$result[] = [$parts[0], $parts[1]];
			}
		}
		return $result;
	}

	public function sendViaApi($to, $mailParams, $message, $options, $attachments = null)
	{
		$curl_url = '';
		$payload = array(
			'sending_server' => $options['smtp_config'][0], // Sử dụng ID SMTP từ options
			'email' => $to,
			'from_email' => $mailParams['from'],
			'from_name' => $mailParams['from_name'],
			'subject' => $mailParams['subject'],
			'reply_to' => $mailParams['reply_to'],
			'addCC' => $this->parseEmailList($options['emailCC']),
			'addBcc' => $this->parseEmailList($options['emailBCC']),
			'template' => $message
		);

		if ($attachments && is_array($attachments)) {
			// Lấy cdnUrl từ mảng attachments
			$attachmentFiles = [];
			foreach ($attachments as $attachment) {
				if (isset($attachment['cdnUrl'])) {
					$attachmentFiles[] = [
						'cdnUrl' => $attachment['cdnUrl'],
						'downloadUrl' => $attachment['downloadUrl'],
						'name' => isset($attachment['name']) ? $attachment['name'] : 'file',
						'mimeType' => isset($attachment['mimeType']) ? $attachment['mimeType'] : 'application/octet-stream',
						'size' => isset($attachment['size']) ? $attachment['size'] : 0
					];
				}
			}
			
			if (!empty($attachmentFiles)) {
				$payload['attachments'] = $attachmentFiles;
				// Log nếu cần
				error_log("📎 Gửi " . count($attachmentFiles) . " file đính kèm");
			}
		}

		if ($options['smtp_config'][1] == 1) {
			$curl_url = 'https://hoabinhclub.com/api/email/service';
		} else {
			$curl_url = 'https://hoabinhclub.com/api/email/service-no-auth';
		}
		$ch = curl_init($curl_url);
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
			'Content-Type: application/json'
		]);

		$response = curl_exec($ch);
		$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		curl_close($ch);

		// print_r()($httpCode);
		// die();

		return $httpCode >= 200 && $httpCode < 300;
	}


	public function getSmtpServers()
	{
		// api url: https://hoabinhclub.com/api/email-servers

		// 		{
		//   "success": true,
		//   "message": "Servers retrieved successfully",
		//   "data": {
		//     "servers": [
		//       {
		//         "id": 18,
		//         "name": "AOSRA-PM2024",
		//         "host": null,
		//         "port": null,
		//         "username": null,
		//         "encryption": null,
		//         "is_auth": 1,
		//         "status": "published",
		//         "created_at": "2024-03-29 09:44:02",
		//         "updated_at": "2024-03-29 09:44:02",
		//         "password_set": false
		//       },
		//       {
		//         "id": 19,
		//         "name": "Isama2024",
		//         "host": null,
		//         "port": null,
		//         "username": null,
		//         "encryption": null,
		//         "is_auth": 1,
		//         "status": "published",
		//         "created_at": "2024-03-29 09:44:02",
		//         "updated_at": "2024-03-29 09:44:02",
		//         "password_set": false
		//       },
		//       {
		//         "id": 26,
		//         "name": "VNNIC",
		//         "host": null,
		//         "port": null,
		//         "username": null,
		//         "encryption": null,
		//         "is_auth": 0,
		//         "status": "published",
		//         "created_at": "2024-03-29 09:44:02",
		//         "updated_at": "2024-03-29 09:44:02",
		//         "password_set": false
		//       },
		//       {
		//         "id": 27,
		//         "name": "VNNIC",
		//         "host": null,
		//         "port": null,
		//         "username": null,
		//         "encryption": null,
		//         "is_auth": 1,
		//         "status": "published",
		//         "created_at": "2024-03-29 09:44:02",
		//         "updated_at": "2024-03-29 09:44:02",
		//         "password_set": false
		//       },
		//       {
		//         "id": 28,
		//         "name": "VNNIC",
		//         "host": null,
		//         "port": null,
		//         "username": null,
		//         "encryption": null,
		//         "is_auth": 0,
		//         "status": "published",
		//         "created_at": "2024-03-29 09:44:02",
		//         "updated_at": "2024-03-29 09:44:02",
		//         "password_set": false
		//       },
		//       {
		//         "id": 17,
		//         "name": "hc2",
		//         "host": null,
		//         "port": null,
		//         "username": null,
		//         "encryption": null,
		//         "is_auth": 1,
		//         "status": "published",
		//         "created_at": "2024-01-06 04:35:00",
		//         "updated_at": "2024-01-06 04:35:00",
		//         "password_set": false
		//       },
		//       {
		//         "id": 13,
		//         "name": "webmaster",
		//         "host": null,
		//         "port": null,
		//         "username": null,
		//         "encryption": null,
		//         "is_auth": 1,
		//         "status": "published",
		//         "created_at": "2023-03-22 03:13:54",
		//         "updated_at": "2023-07-20 13:45:59",
		//         "password_set": false
		//       },
		//       {
		//         "id": 14,
		//         "name": "C&B",
		//         "host": null,
		//         "port": null,
		//         "username": null,
		//         "encryption": null,
		//         "is_auth": 1,
		//         "status": "published",
		//         "created_at": "2023-03-22 03:13:54",
		//         "updated_at": "2023-07-20 13:45:59",
		//         "password_set": false
		//       },
		//       {
		//         "id": 15,
		//         "name": "AVNET",
		//         "host": null,
		//         "port": null,
		//         "username": null,
		//         "encryption": null,
		//         "is_auth": 1,
		//         "status": "published",
		//         "created_at": "2023-03-22 03:13:54",
		//         "updated_at": "2023-07-20 13:45:59",
		//         "password_set": false
		//       },
		//       {
		//         "id": 16,
		//         "name": "iwamsn2024",
		//         "host": null,
		//         "port": null,
		//         "username": null,
		//         "encryption": null,
		//         "is_auth": 1,
		//         "status": "published",
		//         "created_at": "2023-03-22 03:13:54",
		//         "updated_at": "2023-07-20 13:45:59",
		//         "password_set": false
		//       }
		//     ],
		//     "pagination": {
		//       "current_page": 1,
		//       "per_page": 10,
		//       "total": 27,
		//       "last_page": 3,
		//       "from": 1,
		//       "to": 10
		//     }
		//   }
		// }
		$ch = curl_init('https://hoabinhclub.com/api/email-servers');
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, [
			'Content-Type: application/json'
		]);

		$response = curl_exec($ch);
		curl_close($ch);

		if ($response === false) {
			return [];
		}

		$data = json_decode($response, true);
		if (isset($data['success']) && $data['success'] && isset($data['data']['servers'])) {
			return $data['data']['servers'];
		}

		return [];
	}

	public function send_test($to, $subject, $template, $options)
	{

		$config = [
			'port' => 1025,
			'host' => 'mailpit',
			'auth' => null,  // Mailpit không yêu cầu xác thực
		];

		$transport = new Zend_Mail_Transport_Smtp($config['host'], $config);
		Zend_Mail::setDefaultTransport($transport);

		// Gửi email
		$mail = new Zend_Mail('UTF-8');
		$mail->setBodyHtml($template);
		$mail->setFrom('no-reply@yourapp.com', 'Admin');
		$mail->addTo($to);
		$mail->setSubject($subject);

		$cc = $this->get_array_value($options, "cc");
		if ($cc) {
			foreach ($cc as $emailCC) {
				$mail->addCc(trim($emailCC));
			}
		}

		$bcc = $this->get_array_value($options, "bcc");
		if ($bcc) {
			foreach ($bcc as $emailBCC) {
				$mail->addBcc(trim($emailBCC));
			}
		}

		$reply = $this->get_array_value($options, "reply");
		if ($reply) {
			$mail->setReplyTo($reply);
		}
		try {
			$mail->send();
			return true;
		} catch (Exception $e) {
			// "Error sending mail: " . $e->getMessage();
			return false;
		}
	}

	function send_test2($to, $subject, $template)
	{

		ini_set('SMTP', 'localhost');

		ini_set('smtp_port', '1026');

		// Dữ liệu cho template
		$data = [
			'name' => 'Tuấn Louis'
		];

		// Render nội dung từ Blade template

		// Gửi email sử dụng mail() thông thường
		$headers = "MIME-Version: 1.0" . "\r\n";
		$headers .= "Content-Type:text/html;charset=UTF-8" . "\r\n";

		// Additional headers (optional)
		$headers .= 'From: webmaster@example.com' . "\r\n";

		// Sử dụng hàm mail() để gửi email
		mail($to, $subject, $template, $headers);

		return 'Email sent!';
	}

	public function get_array_value(array $array, $key)
	{
		if (array_key_exists($key, $array)) {
			return $array[$key];
		}
	}

	public function sendEmailNoAuth($from, $from_name, $to, $subject, $message, $options)
	{
		// Cấu hình SMTP mặc định
		$smtpHost = '203.119.8.115'; // Hoặc SMTP server của bạn
		$smtpConf = array(
			'auth' => null,
			'port' => 25,
		);

		$connmail = new Zend_Mail_Transport_Smtp($smtpHost, $smtpConf);
		Zend_Mail::setDefaultTransport($connmail);
		$mail = new Zend_Mail('UTF-8');

		$mail->setBodyHtml($message);
		$mail->setFrom($from, $from_name);
		$mail->addTo($to);
		$mail->setSubject($subject);

		// Xử lý CC
		$cc = $this->get_array_value($options, "cc");
		if ($cc) {
			if (is_string($cc)) {
				// Nếu là string, split bằng dấu phay
				$ccList = explode(',', $cc);
				foreach ($ccList as $emailCC) {
					$mail->addCc(trim($emailCC));
				}
			} elseif (is_array($cc)) {
				// Nếu là array
				foreach ($cc as $emailCC) {
					$mail->addCc(trim($emailCC));
				}
			}
		}

		// Xử lý BCC
		$bcc = $this->get_array_value($options, "bcc");
		if ($bcc) {
			if (is_string($bcc)) {
				// Nếu là string, split bằng dấu phay
				$bccList = explode(',', $bcc);
				foreach ($bccList as $emailBCC) {
					$mail->addBcc(trim($emailBCC));
				}
			} elseif (is_array($bcc)) {
				// Nếu là array
				foreach ($bcc as $emailBCC) {
					$mail->addBcc(trim($emailBCC));
				}
			}
		}

		// Xử lý Reply-To
		$reply = $this->get_array_value($options, "reply");
		if ($reply) {
			$mail->setReplyTo($reply);
		}

		// Xử lý emailCC từ options (để tương thích với sendViaApi)
		$emailCC = $this->get_array_value($options, "emailCC");
		if ($emailCC) {
			$ccParsed = $this->parseEmailList($emailCC);
			foreach ($ccParsed as $ccEmail) {
				$mail->addCc($ccEmail[0]); // Lấy email từ array [email, name]
			}
		}

		// Xử lý emailBCC từ options (để tương thích với sendViaApi)
		$emailBCC = $this->get_array_value($options, "emailBCC");
		if ($emailBCC) {
			$bccParsed = $this->parseEmailList($emailBCC);
			foreach ($bccParsed as $bccEmail) {
				$mail->addBcc($bccEmail[0]); // Lấy email từ array [email, name]
			}
		}

		$sent = true;

		try {
			$mail->send($connmail);
		} catch (Zend_Mail_Transport_Exception $e) {
			$sent = false;
			// Log lỗi nếu cần
			error_log("Email sending failed: " . $e->getMessage());
		}

		return $sent;
	}
}
