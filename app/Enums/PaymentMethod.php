<?php

namespace App\Enums;

enum PaymentMethod: int
{
    case QR = 1;
    case CARD = 2;
    case INVOICE = 3;

    public function label(): string
    {
        return match (app()->getLocale()) {
            'ru' => match ($this) {
                self::QR => 'СБП',
                self::CARD => 'Картой',
                self::INVOICE => 'По счёту',
            },
            default => match ($this) {
                self::QR => 'SBP (QR)',
                self::CARD => 'By card',
                self::INVOICE => 'By invoice',
            },
        };
    }

    public function description(): string
    {
        return match (app()->getLocale()) {
            'ru' => match ($this) {
                self::QR => 'Оплатите по QR-коду через мобильное приложение банка',
                self::CARD => 'Оплатите банковской картой на защищённой странице',
                self::INVOICE => 'Сформируем счёт по сохранённым реквизитам компании',
            },
            default => match ($this) {
                self::QR => 'Pay via QR code using your mobile banking app',
                self::CARD => 'Pay by bank card on a secure payment gateway',
                self::INVOICE => 'Generate an invoice using saved company details',
            },
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::QR => 'order.icons.qr',
            self::CARD => 'order.icons.card',
            self::INVOICE => 'order.icons.invoice',
        };
    }
}
