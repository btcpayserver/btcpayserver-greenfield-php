<?php

require __DIR__ . '/../vendor/autoload.php';

use BTCPayServer\Client\MiscellaneousClient;

class Misc
{
    public $apiKey;
    public $host;

    public function __construct()
    {
        $this->apiKey = '';
        $this->host = '';
    }

    public function getPermissionMetadata()
    {
        try {
            $client = new MiscellaneousClient($this->host, $this->apiKey);
            var_dump($client->getPermissionMetadata());
        } catch (\Throwable $e) {
            echo "Error: " . $e->getMessage();
        }
    }

    public function getLanguageCodes()
    {
        try {
            $client = new MiscellaneousClient($this->host, $this->apiKey);
            var_dump($client->getLanguageCodes());
        } catch (\Throwable $e) {
            echo "Error: " . $e->getMessage();
        }
    }

    public function getInvoiceCheckout()
    {
        $invoiceId = 'invoiceidstring';
        $lang = 'en';

        try {
            $client = new MiscellaneousClient($this->host, $this->apiKey);
            var_dump($client->getInvoiceCheckout($invoiceId, $lang));
        } catch (\Throwable $e) {
            echo "Error: " . $e->getMessage();
        }
    }
}

$misc = new Misc();
//$misc->getPermissionMetadata();
//$misc->getLanguageCodes();
//$misc->getInvoiceCheckout();
