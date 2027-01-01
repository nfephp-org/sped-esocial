<?php

namespace NFePHP\eSocial\Tests\Factories;

use NFePHP\eSocial\Factories\EvtRemun;
use NFePHP\eSocial\Tests\ESocialTestCase;

class EvtRemunTest extends ESocialTestCase
{
    private function newPayload(string $tpAcConv): \stdClass
    {
        $data = [
            'indretif' => 1,
            'indapuracao' => 1,
            'perapur' => '2027-01',
            'cpftrab' => '00232133417',
            'dmdev' => [[
                'idedmdev' => 'FOLHA202701',
                'codcateg' => 101,
                'ideadc' => [[
                    'tpacconv' => $tpAcConv,
                    'dsc' => 'Complemento do decimo terceiro',
                    'remunsuc' => 'N',
                    'ideperiodo' => [[
                        'perref' => '2026-12',
                        'ideestablot' => [[
                            'tpinsc' => 1,
                            'nrinsc' => '12345678000195',
                            'codlotacao' => 'LOT1',
                            'remunperant' => [[
                                'matricula' => 'ABC23434',
                                'itensremun' => [[
                                    'codrubr' => 'R5005',
                                    'idetabrubr' => 'TAB1',
                                    'vrrubr' => 150.25,
                                ]],
                            ]],
                        ]],
                    ]],
                ]],
            ]],
        ];

        return json_decode(json_encode($data));
    }

    public function testEveryTpAcConvOfTheXsdIsAccepted()
    {
        foreach (range('A', 'J') as $tpAcConv) {
            // With a certificate, toXML() signs and validates against the event XSD.
            $event = new EvtRemun(
                $this->configJson,
                $this->newPayload($tpAcConv),
                $this->certificate,
                '2027-02-01 10:00:00'
            );
            $document = new \DOMDocument();
            $this->assertTrue($document->loadXML($event->toXML()));
            $this->assertSame($tpAcConv, $document->getElementsByTagName('tpAcConv')->item(0)->textContent);
        }
    }

    public function testUnknownTpAcConvIsRejected()
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('tpacconv');

        new EvtRemun($this->configJson, $this->newPayload('K'), $this->certificate, '2027-02-01 10:00:00');
    }
}
