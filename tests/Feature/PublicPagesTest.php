<?php

namespace Tests\Feature;

use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    public function test_information_pages_render_their_expected_headings(): void
    {
        $pages = [
            [route('profil'), 'Fransisca Nusanumba Ero, S.Si.T., M.P.H.'],
            [route('faskes'), 'Direktori 28 Puskesmas Kabupaten Ende'],
            [route('program'), 'Aksi Bersama Menuju Ende Sehat'],
            [route('news'), 'Berita & Edukasi Kesehatan Ende'],
            [route('documents'), 'Dokumen & Publikasi Kesehatan'],
            [route('contact'), 'Kontak Dinas Kesehatan Kabupaten Ende'],
            [route('sip-sik'), 'Standar Pelayanan & Perizinan SIP/SIK'],
            [route('referrals'), 'Informasi Rujukan Pasien Terintegrasi'],
        ];

        foreach ($pages as [$url, $heading]) {
            $this->get($url)->assertOk()->assertSee($heading);
        }
    }

    public function test_public_images_are_served_from_the_local_image_directory(): void
    {
        $response = $this->get(route('images.show', ['image' => 'dinkes-ende.webp']));

        $response->assertOk()->assertHeader('content-type', 'image/webp');
    }

    public function test_headshot_is_served_as_a_jpeg_image(): void
    {
        $response = $this->get(route('images.show', ['image' => 'fransisca-nusanumba-ero.jfif']));

        $response->assertOk()->assertHeader('content-type', 'image/jpeg');
    }

    public function test_home_page_displays_the_director_photo_and_google_maps_location(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee(route('images.show', ['image' => 'fransisca-nusanumba-ero.jfif']))
            ->assertSee('Dinas Kesehatan Kabupaten Ende di Google Maps')
            ->assertSee('google.com/maps');
    }

    public function test_facility_directory_has_location_controls_for_health_facilities(): void
    {
        $response = $this->get(route('faskes'));

        $response->assertOk()
            ->assertSee('data-facility-map-search="Puskesmas Kota Ende"', false)
            ->assertSee('data-facility-map-search="RSUD Ende"', false)
            ->assertSee('id="facility-map"', false)
            ->assertSee('google.com/maps?q=');
    }

    public function test_unapproved_images_are_not_served(): void
    {
        $this->get('/images/not-approved.png')->assertNotFound();
    }
}
