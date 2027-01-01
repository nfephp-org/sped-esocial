<?php

namespace NFePHP\eSocial\Tests\Factories;

use NFePHP\eSocial\Factories\EvtProcTrab;
use NFePHP\eSocial\Tests\ESocialTestCase;

class EvtProcTrabTest extends ESocialTestCase
{
    private function signedDocument(array $indemnity): \DOMDocument
    {
        $data = [
            'indretif' => 1,
            'origem' => 1,
            'nrproctrab' => '12345678920265123456',
            'infoprocjud' => [
                'dtsent' => '2026-11-10',
                'ufvara' => 'SP',
                'codmunic' => '3550308',
                'idvara' => '11',
            ],
            'cpftrab' => '00232133417',
            'infocontr' => [[
                'tpcontr' => 1,
                'indcontr' => 'S',
                'indcateg' => 'N',
                'indnatativ' => 'N',
                'indmotdeslig' => 'N',
                'matricula' => 'ABC23434',
                'ideestab' => [
                    'tpinsc' => 1,
                    'nrinsc' => '12345678000195',
                    'infovlr' => [
                        'compini' => '2026-01',
                        'compfim' => '2026-10',
                        'indreperc' => 2,
                    ] + $indemnity,
                ],
            ]],
        ];

        // With a certificate, toXML() signs and validates against the event XSD.
        $event = new EvtProcTrab(
            $this->configJson,
            json_decode(json_encode($data)),
            $this->certificate,
            '2026-12-01 10:00:00'
        );
        $document = new \DOMDocument();
        $this->assertTrue($document->loadXML($event->toXML()));

        return $document;
    }

    public function testOmittedIndemnityFields()
    {
        $document = $this->signedDocument([]);

        $this->assertSame(0, $document->getElementsByTagName('indenSD')->length);
        $this->assertSame(0, $document->getElementsByTagName('indenAbono')->length);
    }

    public function testInformedIndemnityFieldsAreEmitted()
    {
        $document = $this->signedDocument(['indensd' => 'S', 'indenabono' => 'S']);

        $this->assertSame('S', $document->getElementsByTagName('indenSD')->item(0)->textContent);
        $this->assertSame('S', $document->getElementsByTagName('indenAbono')->item(0)->textContent);
    }
}
