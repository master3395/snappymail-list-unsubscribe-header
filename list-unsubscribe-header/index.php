<?php

/**
 * Adds List-Unsubscribe and List-Unsubscribe-Post on outbound mail (RFC 2369 / RFC 8058).
 */
class ListUnsubscribeHeaderPlugin extends \RainLoop\Plugins\AbstractPlugin
{
	const
		NAME = 'List-Unsubscribe headers',
		AUTHOR = 'Master3395',
		URL = 'https://newstargeted.com/',
		VERSION = '1.0.1',
		RELEASE = '2026-04-11',
		REQUIRED = '2.0.0',
		DESCRIPTION = 'Adds List-Unsubscribe and List-Unsubscribe-Post for bulk/mailing-list best practices.';

	public function Init() : void
	{
		$this->addHook('filter.send-message', 'FilterSendMessage');
	}

	/**
	 * @param \MailSo\Mime\Message $oMessage
	 */
	public function FilterSendMessage(&$oMessage) : void
	{
		if ($oMessage instanceof \MailSo\Mime\Message) {
			$oMessage->SetCustomHeader(
				\MailSo\Mime\Enumerations\Header::LIST_UNSUBSCRIBE,
				'<https://newstargeted.com/list-unsubscribe-endpoint.php>, <mailto:postmaster@newstargeted.com>'
			);
			$oMessage->SetCustomHeader('List-Unsubscribe-Post', 'List-Unsubscribe=One-Click');
		}
	}
}
