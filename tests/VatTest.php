<?php
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../classes/Vat.php';

class VatTest extends TestCase
{
    public function testRateForKnownCountries()
    {
        $vat = new Vat();
        $this->assertEquals(0.25, $vat->rateFor('SE'));
        $this->assertEquals(0.0, $vat->rateFor('NO'));
    }

    public function testRateForUnknownCountryDefaults()
    {
        $vat = new Vat();
        $this->assertEquals(0.25, $vat->rateFor('FR'));
    }

    public function testNoteForSweden()
    {
        $vat = new Vat();
        $this->assertEquals('', $vat->note('SE'));
    }

    public function testNoteForNorway()
    {
        $vat = new Vat();
        $this->assertEquals('Export of services, VAT not applicable.', $vat->note('NO'));
    }

    public function testNoteForOther()
    {
        $vat = new Vat();
        $this->assertEquals('Reverse charge, Art. 196 Directive 2006/112/EC.', $vat->note('DE'));
    }
}
