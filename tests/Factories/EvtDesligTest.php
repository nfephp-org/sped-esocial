<?php

namespace NFePHP\eSocial\Tests\Factories;

use NFePHP\eSocial\Factories\EvtDeslig;
use NFePHP\eSocial\Tests\ESocialTestCase;

class EvtDesligTest extends ESocialTestCase
{
    private function newPayload(string $tpAcConv): \stdClass
    {
        $data = [
            'indretif' => 1,
            'cpftrab' => '00232133417',
            'matricula' => 'ABC23434',
            'mtvdeslig' => '02',
            'dtdeslig' => '2027-01-15',
            'indpagtoapi' => 'N',
            'verbasresc' => ['dmdev' => [[
                'idedmdev' => 'RESC202701',
                'infoperant' => ['ideadc' => [[
                    'dtacconv' => '2027-01-10',
                    'tpacconv' => $tpAcConv,
                    'dsc' => 'Complemento do decimo terceiro',
                    'ideperiodo' => [[
                        'perref' => '2026-12',
                        'ideestablot' => [[
                            'tpinsc' => '1',
                            'nrinsc' => '12345678000195',
                            'codlotacao' => 'LOT1',
                            'detverbas' => [[
                                'codrubr' => 'R5005',
                                'idetabrubr' => 'TAB1',
                                'vrrubr' => 150.25,
                            ]],
                        ]],
                    ]],
                ]]],
            ]]],
        ];

        return json_decode(json_encode($data));
    }

    public function testEveryTpAcConvOfTheXsdIsAccepted()
    {
        foreach (['A', 'B', 'C', 'D', 'E', 'G', 'H', 'I', 'J'] as $tpAcConv) {
            // With a certificate, toXML() signs and validates against the event XSD.
            $event = new EvtDeslig(
                $this->configJson,
                $this->newPayload($tpAcConv),
                $this->certificate,
                '2027-01-20 10:00:00'
            );
            $document = new \DOMDocument();
            $this->assertTrue($document->loadXML($event->toXML()));
            $this->assertSame($tpAcConv, $document->getElementsByTagName('tpAcConv')->item(0)->textContent);
        }
    }
}
