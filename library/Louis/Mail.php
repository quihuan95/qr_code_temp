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
}
