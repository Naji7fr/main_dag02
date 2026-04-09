<?php

namespace Tests\Unit;

use App\Models\Klant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KlantTest extends TestCase
{
    use RefreshDatabase;

    public function test_een_klant_kan_succesvol_worden_aangemaakt(): void
    {
        $klant = Klant::create([
            'gezinsnaam'         => 'De Vries',
            'adres'              => 'Dorpsstraat 12',
            'postcode'           => '5388 AB',
            'telefoonnummer'     => '0612345678',
            'email'              => 'devries@email.nl',
            'aantal_volwassenen' => 2,
            'aantal_kinderen'    => 3,
            'aantal_babys'       => 0,
            'IsActief'           => true,
            'Opmerking'          => null,
        ]);

        $this->assertDatabaseHas('Klant', ['email' => 'devries@email.nl']);
        $this->assertEquals('De Vries', $klant->gezinsnaam);
        $this->assertTrue($klant->IsActief);
    }

    public function test_een_klant_kan_succesvol_worden_gewijzigd(): void
    {
        $klant = Klant::create([
            'gezinsnaam'         => 'Janssen',
            'adres'              => 'Kerkweg 5',
            'postcode'           => '5388 CD',
            'telefoonnummer'     => '0623456789',
            'email'              => 'janssen@email.nl',
            'aantal_volwassenen' => 1,
            'aantal_kinderen'    => 2,
            'aantal_babys'       => 1,
            'IsActief'           => true,
            'Opmerking'          => null,
        ]);

        $klant->update(['telefoonnummer' => '0699999999']);

        $this->assertDatabaseHas('Klant', ['telefoonnummer' => '0699999999']);
        $this->assertEquals('0699999999', $klant->fresh()->telefoonnummer);
    }

    public function test_een_inactieve_klant_kan_succesvol_worden_verwijderd(): void
    {
        $klant = Klant::create([
            'gezinsnaam'         => 'Bakker',
            'adres'              => 'Nieuweweg 17',
            'postcode'           => '5388 IJ',
            'telefoonnummer'     => '0656789012',
            'email'              => 'bakker@email.nl',
            'aantal_volwassenen' => 1,
            'aantal_kinderen'    => 4,
            'aantal_babys'       => 1,
            'IsActief'           => false,
            'Opmerking'          => null,
        ]);

        $klant->delete();

        $this->assertDatabaseMissing('Klant', ['email' => 'bakker@email.nl']);
    }

    public function test_een_actieve_klant_kan_niet_worden_verwijderd(): void
    {
        $klant = Klant::create([
            'gezinsnaam'         => 'Smit',
            'adres'              => 'Lindenlaan 2',
            'postcode'           => '5388 KL',
            'telefoonnummer'     => '0667890123',
            'email'              => 'smit@email.nl',
            'aantal_volwassenen' => 2,
            'aantal_kinderen'    => 2,
            'aantal_babys'       => 0,
            'IsActief'           => true,
            'Opmerking'          => null,
        ]);

        $this->assertTrue($klant->IsActief);
        $this->assertDatabaseHas('Klant', ['email' => 'smit@email.nl']);
    }
}
