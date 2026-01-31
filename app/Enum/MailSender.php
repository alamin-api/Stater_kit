<?php
namespace app\Enum;

enum MailSender: string {
    case COMPANY = 'company';
    case NOREPLY = 'noreply';
}
