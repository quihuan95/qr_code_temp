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

	public function sendViaApi($from, $from_name, $to, $subject, $message, $options)
	{


		// $payload = [
		// 	'sending_server' => 13,
		// 	'from' => [
		// 		'email' => 'webmaster@hoabinh-group.com',
		// 		'name' => $from_name
		// 	],
		// 	'to' => [
		// 		'email' => $to
		// 	],
		// 	'subject' => $subject,
		// 	'content' => [
		// 		'type' => 'text/html',
		// 		'value' => $message
		// 	]
		// ];

		// private function getEmailOptions($params)
		// {
		// 	$options = [];
		// 	if ($params['emailCC']) {
		// 		$options['cc'] = explode(',', $params['emailCC']);
		// 	}
		// 	if ($params['emailBCC']) {
		// 		$options['bcc'] = explode(',', $params['emailBCC']);
		// 	}

		// 	return $options;
		// }

		// $options['addCC'] = array_map(function ($recipient) {
		// 	return [
		// 		$recipient['email'],
		// 		$recipient['email']
		// 	];
		// }, $options['cc']);

		// $options['addBCC'] = array_map(function ($recipient) {
		// 	return [
		// 		$recipient['email'],
		// 		$recipient['email']
		// 	];
		// }, $options['bcc']);

		// 		$payload = array(
// 			'sending_server' => 26,
// 			'email' => $to,
// 			'from_email' => $from,
// 			'from_name' => $from_name,
// 			'subject' => $subject,
// 			'reply_to' => 'vic@vnnic.vn',
// 			'addCC' => $this->parseEmailList($options['emailCC']),
// 			'addBcc' => $this->parseEmailList($options['emailBCC']),
// 			'template' => $message
// 		);

		$payload = array(
			'sending_server' => 26,
			'email' => $to,
			'from_email' => 'vic@vnnic.vn',
			'from_name' => 'VNNIC Internet Conference 2025',
			'subject' => $subject,
			'reply_to' => 'vic@vnnic.vn',
			'addCC' => $this->parseEmailList($options['emailCC']),
			'addBcc' => $this->parseEmailList($options['emailBCC']),
			'template' => $message
		);



		// Add CC recipients if present
		// $cc = $this->get_array_value($options, "cc");
		// if ($cc) {
		// 	$payload['cc'] = array_map(function ($email) {
		// 		return ['email' => trim($email)];
		// 	}, $cc);
		// }

		// // Add BCC recipients if present
		// $bcc = $this->get_array_value($options, "bcc");
		// if ($bcc) {
		// 	$payload['bcc'] = array_map(function ($email) {
		// 		return ['email' => trim($email)];
		// 	}, $bcc);
		// }

		// // Add reply-to if present
		// $reply = $this->get_array_value($options, "reply");
		// if ($reply) {
		// 	$payload['reply_to'] = ['email' => $reply];
		// }

		//$ch = curl_init('https://hoabinhclub.com/api/email/service');
		$ch = curl_init('https://hoabinhclub.com/api/email/service-no-auth');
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