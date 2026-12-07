<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DivisionSeeder extends Seeder
{
    public function run()
    {
        DB::table('divisions')->insert([
            // OB
            ['organisation_id' => 1, 'uuid' => (string) Str::uuid(), 'name' => 'Headquarters', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 1, 'uuid' => (string) Str::uuid(), 'name' => 'Accounts section', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 1, 'uuid' => (string) Str::uuid(), 'name' => 'Cabinet Secretariat', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 1, 'uuid' => (string) Str::uuid(), 'name' => 'State House', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 1, 'uuid' => (string) Str::uuid(), 'name' => 'Climate Change and Disaster Risk management Division', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 1, 'uuid' => (string) Str::uuid(),'name' => 'Kiribati Meteorological Services', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 1, 'uuid' => (string) Str::uuid(),'name' => 'Kiritimati Meteorological Services', 'location' => 'Kiritimati', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 1, 'uuid' => (string) Str::uuid(),'name' => 'Supernumerary Posts', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 1, 'uuid' => (string) Str::uuid(),'name' => 'Communication Unit', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 1,'uuid' => (string) Str::uuid(), 'name' => 'Supernumerary Posts 2', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],

            // PSO
            ['organisation_id' => 2, 'uuid' => (string) Str::uuid(), 'name' => 'Policy Development and Support Services', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 2, 'uuid' => (string) Str::uuid(), 'name' => 'Planning Unit', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 2, 'uuid' => (string) Str::uuid(),'name' => 'ICT Division', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 2, 'uuid' => (string) Str::uuid(),'name' => 'Human Resource Management Centre', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 2, 'uuid' => (string) Str::uuid(),'name' => 'Public Sector Performance Management Division', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 2, 'uuid' => (string) Str::uuid(),'name' => 'Integrity and Corruption Control Division', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 2, 'uuid' => (string) Str::uuid(),'name' => 'Supernumerary Posts', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],

            // Judiciary
            ['organisation_id' => 3, 'uuid' => (string) Str::uuid(), 'name' => 'Headquarters', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 3, 'uuid' => (string) Str::uuid(),'name' => 'Account Section', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 3, 'uuid' => (string) Str::uuid(), 'name' => 'Magistrate Division', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 3, 'uuid' => (string) Str::uuid(), 'name' => 'Technical Division', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 3, 'uuid' => (string) Str::uuid(),'name' => 'Supernumerary Posts', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],

            // KPS
            ['organisation_id' => 4, 'uuid' => (string) Str::uuid(), 'name' => 'Headquarters', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 4,  'uuid' => (string) Str::uuid(),'name' => 'Account Section', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 4,  'uuid' => (string) Str::uuid(),'name' => 'Civilian Staff', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 4,  'uuid' => (string) Str::uuid(),'name' => 'Kiritimati Branch', 'location' => 'Kiritimati', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 4,  'uuid' => (string) Str::uuid(),'name' => 'Supernumerary Posts', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],

            // PSC
            ['organisation_id' => 5, 'uuid' => (string) Str::uuid(), 'name' => 'Headquarters', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 5, 'uuid' => (string) Str::uuid(), 'name' => 'Account Section', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],
            
            // MFAI
            ['organisation_id' => 6,  'uuid' => (string) Str::uuid(),'name' => 'Admin, Policy and Support services', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 6,  'uuid' => (string) Str::uuid(),'name' => 'Multilateral Affairs', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 6,  'uuid' => (string) Str::uuid(),'name' => 'Kiribati Permanent Mission to the UN', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 6,  'uuid' => (string) Str::uuid(),'name' => 'Bilateral Affairs', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 6,  'uuid' => (string) Str::uuid(),'name' => 'Consular Affairs', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 6,  'uuid' => (string) Str::uuid(),'name' => 'Protocol and Ceremonial Affairs', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 6,  'uuid' => (string) Str::uuid(),'name' => 'Kiribati High Commission in New Zealand', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 6,  'uuid' => (string) Str::uuid(),'name' => 'Kiribati High Commission in Australia', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 6,  'uuid' => (string) Str::uuid(),'name' => 'Asia Pacific', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 6,  'uuid' => (string) Str::uuid(),'name' => 'Kiribati Embassy Peoples Republic of China', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 6,  'uuid' => (string) Str::uuid(),'name' => 'Kiribati High Commission Fiji', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 6,  'uuid' => (string) Str::uuid(),'name' => 'Kiribati Geneva Mission', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 6,  'uuid' => (string) Str::uuid(),'name' => 'APS Supernumerary Posts', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 6,  'uuid' => (string) Str::uuid(),'name' => 'Immigration Services', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 6,  'uuid' => (string) Str::uuid(),'name' => 'Kiritimati Branch', 'location' => 'Kiritimati', 'created_at' => now(), 'updated_at' => now(),],
            
            // MCIA
            ['organisation_id' => 7, 'uuid' => (string) Str::uuid(), 'name' => 'Headquarters', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 7,  'uuid' => (string) Str::uuid(),'name' => 'Account Section', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 7,  'uuid' => (string) Str::uuid(),'name' => 'ICT Division', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 7,  'uuid' => (string) Str::uuid(),'name' => 'Election Unit', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 7,  'uuid' => (string) Str::uuid(),'name' => 'Cultural Division', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 7,  'uuid' => (string) Str::uuid(),'name' => 'Local Government Section', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 7,  'uuid' => (string) Str::uuid(),'name' => 'Outer Island Maintenance Unit', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 7,  'uuid' => (string) Str::uuid(),'name' => 'Rural Planning Unit', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 7,  'uuid' => (string) Str::uuid(),'name' => 'Supernumerary Posts', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],

            // MELAD
            ['organisation_id' => 8,  'uuid' => (string) Str::uuid(),'name' => 'Headquarters', 'location' => 'Bikenibeu', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 8,  'uuid' => (string) Str::uuid(),'name' => 'Account Section', 'location' => 'Bikenibeu', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 8,  'uuid' => (string) Str::uuid(),'name' => 'Agriculture Division', 'location' => 'Bikenibeu', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 8,  'uuid' => (string) Str::uuid(),'name' => 'Accounts Section', 'location' => 'Bikenibeu', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 8,  'uuid' => (string) Str::uuid(),'name' => 'Kiritimati Branch', 'location' => 'Kiritimati', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 8,  'uuid' => (string) Str::uuid(),'name' => 'Environment and Conservation Division', 'location' => 'Bikenibeu', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 8,  'uuid' => (string) Str::uuid(),'name' => 'Lands Management Division', 'location' => 'Bikenibeu', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 8,  'uuid' => (string) Str::uuid(),'name' => 'Kiritimati Branch 2', 'location' => 'Kiritimati', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 8,  'uuid' => (string) Str::uuid(),'name' => 'Wildlife Unit', 'location' => 'Kiritimati', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 8,  'uuid' => (string) Str::uuid(),'name' => 'Supernumerary Posts', 'location' => 'Bikenibeu', 'created_at' => now(), 'updated_at' => now(),],
            
            // Parliament
            ['organisation_id' => 9, 'uuid' => (string) Str::uuid(), 'name' => 'Headquarters', 'location' => 'Ambo', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 9,  'uuid' => (string) Str::uuid(),'name' => 'Account Section', 'location' => 'Ambo', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 9,  'uuid' => (string) Str::uuid(),'name' => 'Parilament Committee', 'location' => 'Ambo', 'created_at' => now(), 'updated_at' => now(),],

            // MTCIC
            ['organisation_id' => 10,  'uuid' => (string) Str::uuid(),'name' => 'Headquarters', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 10,  'uuid' => (string) Str::uuid(),'name' => 'Accounts Section', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 10,  'uuid' => (string) Str::uuid(),'name' => 'ICT and BIU Division', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 10,  'uuid' => (string) Str::uuid(),'name' => 'Business Promotion Centre', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 10,  'uuid' => (string) Str::uuid(),'name' => 'Quality Promotion Division', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 10,  'uuid' => (string) Str::uuid(),'name' => 'Investment Promotion Division', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 10,  'uuid' => (string) Str::uuid(),'name' => 'Trade Promotion Division', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 10,  'uuid' => (string) Str::uuid(),'name' => 'Industry Development and Promotion Division', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 10,  'uuid' => (string) Str::uuid(),'name' => 'Business Promotion Division', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 10,  'uuid' => (string) Str::uuid(),'name' => 'Business Regulatory Centre', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 10,  'uuid' => (string) Str::uuid(),'name' => 'Consumer Protection Division', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 10,  'uuid' => (string) Str::uuid(),'name' => 'Meteorology Division', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 10,  'uuid' => (string) Str::uuid(),'name' => 'Cooperative and Credit Union Regulatory and Compliance Division', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 10,  'uuid' => (string) Str::uuid(),'name' => 'Intellectual Property Division', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 10,  'uuid' => (string) Str::uuid(),'name' => 'Business and companies registry and compliance division', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 10, 'uuid' => (string) Str::uuid(), 'name' => 'Tourism Division', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 10, 'uuid' => (string) Str::uuid(), 'name' => 'Support Unit (Kiritimati Division)', 'location' => 'Kiritimati', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 10,  'uuid' => (string) Str::uuid(),'name' => 'Business Promotion Unit', 'location' => 'Kiritimati', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 10,  'uuid' => (string) Str::uuid(),'name' => 'Business Regulatory Unit', 'location' => 'Kiritimati', 'created_at' => now(), 'updated_at' => now(),],
            
            // KNAO
            ['organisation_id' => 11, 'uuid' => (string) Str::uuid(), 'name' => 'Headquarters', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 11,  'uuid' => (string) Str::uuid(),'name' => 'Account Section', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 11,  'uuid' => (string) Str::uuid(),'name' => 'Information Communication Technology Unit', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 11,  'uuid' => (string) Str::uuid(),'name' => 'Central Government Unit', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 11, 'uuid' => (string) Str::uuid(), 'name' => 'Local Government Unit', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 11, 'uuid' => (string) Str::uuid(), 'name' => 'State Owned Entities Unit', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 11, 'uuid' => (string) Str::uuid(), 'name' => 'Project Unit', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 11, 'uuid' => (string) Str::uuid(), 'name' => 'Performance Audit and HR Unit', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            
            // OAG
            ['organisation_id' => 12,  'uuid' => (string) Str::uuid(),'name' => 'Corporate Services Division', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 12,  'uuid' => (string) Str::uuid(),'name' => 'Account Section', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 12, 'uuid' => (string) Str::uuid(), 'name' => 'Drafting Division', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 12, 'uuid' => (string) Str::uuid(), 'name' => 'Civil Division', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 12, 'uuid' => (string) Str::uuid(), 'name' => 'Criminal Division', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            
            // MFOR
            ['organisation_id' => 13,  'uuid' => (string) Str::uuid(),'name' => 'Corporate Services Division', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 13, 'uuid' => (string) Str::uuid(), 'name' => 'Account Section', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 13, 'uuid' => (string) Str::uuid(), 'name' => 'Information Communication Technology Unit', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 13,  'uuid' => (string) Str::uuid(),'name' => 'Coastal Fisheries Division', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 13,  'uuid' => (string) Str::uuid(),'name' => 'Accounts Section', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 13,  'uuid' => (string) Str::uuid(),'name' => 'Te Tia Akawa', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 13, 'uuid' => (string) Str::uuid(), 'name' => 'Seafood Verification Division', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 13,  'uuid' => (string) Str::uuid(),'name' => 'Oceanic Fisheries Division', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 13,  'uuid' => (string) Str::uuid(),'name' => 'Geo Science Division', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 13,  'uuid' => (string) Str::uuid(),'name' => 'Planning and Development Division', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 13,  'uuid' => (string) Str::uuid(),'name' => 'Kiritimati Branch', 'location' => 'Kiritimati', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 13,  'uuid' => (string) Str::uuid(),'name' => 'Supernumerary Posts', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            
            // MHMS
            ['organisation_id' => 14, 'uuid' => (string) Str::uuid(), 'name' => 'Headquarters', 'location' => 'Nawerewere', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 14,  'uuid' => (string) Str::uuid(),'name' => 'Planning Unit', 'location' => 'Nawerewere', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 14,  'uuid' => (string) Str::uuid(),'name' => 'Accounts Section', 'location' => 'Nawerewere', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 14,  'uuid' => (string) Str::uuid(),'name' => 'Dental Services', 'location' => 'Nawerewere', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 14,  'uuid' => (string) Str::uuid(),'name' => 'Health Information Services', 'location' => 'Nawerewere', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 14,  'uuid' => (string) Str::uuid(),'name' => 'Hospital Services', 'location' => 'Nawerewere', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 14,  'uuid' => (string) Str::uuid(),'name' => 'Laboratory Services', 'location' => 'Nawerewere', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 14, 'uuid' => (string) Str::uuid(), 'name' => 'Health Promotion Services', 'location' => 'Nawerewere', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 14, 'uuid' => (string) Str::uuid(), 'name' => 'Public Health Services', 'location' => 'Nawerewere', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 14,  'uuid' => (string) Str::uuid(),'name' => 'Rehabilitation unit', 'location' => 'Nawerewere', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 14,  'uuid' => (string) Str::uuid(),'name' => 'Eye Division', 'location' => 'Nawerewere', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 14,  'uuid' => (string) Str::uuid(),'name' => 'Pharmacy and Medical Services', 'location' => 'Nawerewere', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 14,  'uuid' => (string) Str::uuid(),'name' => 'Medical Imaging Services', 'location' => 'Nawerewere', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 14,  'uuid' => (string) Str::uuid(),'name' => 'Biomedical Engineering Division', 'location' => 'Nawerewere', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 14,  'uuid' => (string) Str::uuid(),'name' => 'Support Services', 'location' => 'Nawerewere', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 14,  'uuid' => (string) Str::uuid(),'name' => 'Kiritimati Branch', 'location' => 'Nawerewere', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 14,  'uuid' => (string) Str::uuid(),'name' => 'Nursing Services', 'location' => 'Nawerewere', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 14,  'uuid' => (string) Str::uuid(),'name' => 'School of Nursing and Health', 'location' => 'Nawerewere', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 14,  'uuid' => (string) Str::uuid(),'name' => 'Hospital Services - Southern Kiribati Hospital (SKH)', 'location' => 'Tabiteuea', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 14,  'uuid' => (string) Str::uuid(),'name' => 'Nursing Services (SKH)', 'location' => 'Tabiteuea', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 14,  'uuid' => (string) Str::uuid(),'name' => 'Administration (SKH)', 'location' => 'Tabiteuea', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 14,  'uuid' => (string) Str::uuid(),'name' => 'Support Services (SKH)', 'location' => 'Tabiteuea', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 14,  'uuid' => (string) Str::uuid(),'name' => 'Supernumerary Posts', 'location' => 'Nawerewere', 'created_at' => now(), 'updated_at' => now(),],
            
            // MOE
            ['organisation_id' => 15,  'uuid' => (string) Str::uuid(),'name' => 'Headquarters', 'location' => 'Bikenibeu', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 15,  'uuid' => (string) Str::uuid(),'name' => 'Accounts Section Headquarters', 'location' => 'Bikenibeu', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 15,  'uuid' => (string) Str::uuid(),'name' => 'Policy, Planning, Research and Development Division', 'location' => 'Bikenibeu', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 15,  'uuid' => (string) Str::uuid(),'name' => 'Scholarship and Senior Secondary Unit', 'location' => 'Bikenibeu', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 15,  'uuid' => (string) Str::uuid(),'name' => 'Curriculum Development and Assessment Division', 'location' => 'Bikenibeu', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 15,  'uuid' => (string) Str::uuid(),'name' => 'Kiribati Qualification Agency', 'location' => 'Bikenibeu', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 15,  'uuid' => (string) Str::uuid(),'name' => 'Junior Secondary School Division', 'location' => 'Bikenibeu', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 15, 'uuid' => (string) Str::uuid(), 'name' => 'KGV and EBS Secondary School', 'location' => 'Bikenibeu', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 15,  'uuid' => (string) Str::uuid(),'name' => 'Accounts Section KGV&EBS', 'location' => 'Bikenibeu', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 15,  'uuid' => (string) Str::uuid(),'name' => 'Kiribati Teachers College', 'location' => 'Bikenibeu', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 15,  'uuid' => (string) Str::uuid(),'name' => 'Accounts Section KTC', 'location' => 'Bikenibeu', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 15,  'uuid' => (string) Str::uuid(),'name' => 'Library Section', 'location' => 'Bikenibeu', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 15,  'uuid' => (string) Str::uuid(),'name' => 'Accounts Section Library', 'location' => 'Bikenibeu', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 15,  'uuid' => (string) Str::uuid(),'name' => 'Archives Section', 'location' => 'Bikenibeu', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 15,  'uuid' => (string) Str::uuid(),'name' => 'Accounts Section Archives', 'location' => 'Bikenibeu', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 15,  'uuid' => (string) Str::uuid(),'name' => 'Primary Section', 'location' => 'Bikenibeu', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 15,  'uuid' => (string) Str::uuid(),'name' => 'Teabike High School', 'location' => 'Bikenibeu', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 15,  'uuid' => (string) Str::uuid(),'name' => 'Accounts Section Teabike', 'location' => 'Bikenibeu', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 15,  'uuid' => (string) Str::uuid(),'name' => 'Early Childhood Care and Education', 'location' => 'Bikenibeu', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 15,  'uuid' => (string) Str::uuid(),'name' => 'Supernumerary Posts', 'location' => 'Bikenibeu', 'created_at' => now(), 'updated_at' => now(),],
            
            // MICT
            ['organisation_id' => 16,  'uuid' => (string) Str::uuid(),'name' => 'Corporate Services', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 16,  'uuid' => (string) Str::uuid(),'name' => 'Accounts Section', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 16,  'uuid' => (string) Str::uuid(),'name' => 'Digital Transformation Office', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 16,  'uuid' => (string) Str::uuid(),'name' => 'Research and Development Division', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 16,  'uuid' => (string) Str::uuid(),'name' => 'Civil Aviation Division', 'location' => 'Tabaonga', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 16,  'uuid' => (string) Str::uuid(),'name' => 'Airport Services Division', 'location' => 'Bonriki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 16,  'uuid' => (string) Str::uuid(),'name' => 'Kiritimati Branch', 'location' => 'Kiritimati', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 16,  'uuid' => (string) Str::uuid(),'name' => 'Fire Division (Tarawa)', 'location' => 'Bonriki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 16,  'uuid' => (string) Str::uuid(),'name' => 'Government Printery', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 16,  'uuid' => (string) Str::uuid(),'name' => 'Marine Division', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 16,  'uuid' => (string) Str::uuid(),'name' => 'Accounts Section 2', 'location' => 'Kiritimati', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 16,  'uuid' => (string) Str::uuid(),'name' => 'Kiribati Post', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 16,  'uuid' => (string) Str::uuid(),'name' => 'Supernumeracy Posts', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],

            // MFED
            ['organisation_id' => 17,  'uuid' => (string) Str::uuid(),'name' => 'Headquarters', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 17,  'uuid' => (string) Str::uuid(),'name' => 'Accounts Section', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 17,  'uuid' => (string) Str::uuid(),'name' => 'Accounting Division', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 17,  'uuid' => (string) Str::uuid(),'name' => 'Customs Division', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 17,  'uuid' => (string) Str::uuid(),'name' => 'Internal Audit Division', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 17,  'uuid' => (string) Str::uuid(),'name' => 'Central Procurement Office', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 17, 'uuid' => (string) Str::uuid(), 'name' => 'National Economic Planning Office', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 17,  'uuid' => (string) Str::uuid(),'name' => 'Statistic Office', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 17,  'uuid' => (string) Str::uuid(),'name' => 'Taxation Division', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 17,  'uuid' => (string) Str::uuid(),'name' => 'Information Technology Services Division', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 17,  'uuid' => (string) Str::uuid(),'name' => 'Supernumerary Posts', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            
            // MISE
            ['organisation_id' => 18,  'uuid' => (string) Str::uuid(),'name' => 'Headquarters', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 18,  'uuid' => (string) Str::uuid(),'name' => 'Accounts Section', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 18, 'uuid' => (string) Str::uuid(), 'name' => 'ICT Unit', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 18, 'uuid' => (string) Str::uuid(), 'name' => 'Division of Engineering', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 18, 'uuid' => (string) Str::uuid(), 'name' => 'Quality Control and Inspection Unit', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 18, 'uuid' => (string) Str::uuid(), 'name' => 'Civil Engineering Section', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 18,  'uuid' => (string) Str::uuid(),'name' => 'Building and Furnishing (Construction Section)', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 18,  'uuid' => (string) Str::uuid(),'name' => 'Building and Maintenance Division (Merging Joinery and Construction Sections)', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 18,  'uuid' => (string) Str::uuid(),'name' => 'Building and Furnishing (Joinery Section)', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 18,  'uuid' => (string) Str::uuid(),'name' => 'Energy Division', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 18,  'uuid' => (string) Str::uuid(),'name' => 'Architectural Services', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 18,  'uuid' => (string) Str::uuid(),'name' => 'Cost Planning Services', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 18,  'uuid' => (string) Str::uuid(),'name' => 'Planning Project Unit', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 18,  'uuid' => (string) Str::uuid(),'name' => 'Water and Sanitation Engineering Services', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 18,  'uuid' => (string) Str::uuid(),'name' => 'Supernumerary Posts', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],

            // MEHR
            ['organisation_id' => 19, 'uuid' => (string) Str::uuid(), 'name' => 'Headquarters', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 19, 'uuid' => (string) Str::uuid(), 'name' => 'Accounts Section', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 19, 'uuid' => (string) Str::uuid(), 'name' => 'Marine Training Centre', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 19,  'uuid' => (string) Str::uuid(),'name' => 'Labour Division', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 19,  'uuid' => (string) Str::uuid(),'name' => 'Kiribati Institute of Technology', 'location' => 'Betio', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 19,  'uuid' => (string) Str::uuid(),'name' => 'Accounts Section', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 19,  'uuid' => (string) Str::uuid(),'name' => 'Kiritimati Branch', 'location' => 'Kiritimati', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 19, 'uuid' => (string) Str::uuid(), 'name' => 'Supernumerary Posts', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            
            // MLPID
            ['organisation_id' => 20, 'uuid' => (string) Str::uuid(), 'name' => 'Headquarters', 'location' => 'Kiritimati', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 20, 'uuid' => (string) Str::uuid(), 'name' => 'Accounts Section', 'location' => 'Kiritimati', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 20, 'uuid' => (string) Str::uuid(), 'name' => 'Information Technology Unit', 'location' => 'Kiritimati', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 20, 'uuid' => (string) Str::uuid(), 'name' => 'Development Planning Unit', 'location' => 'Kiritimati', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 20, 'uuid' => (string) Str::uuid(), 'name' => 'Linnix Agency Office (Tarawa)', 'location' => 'Kiritimati', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 20, 'uuid' => (string) Str::uuid(), 'name' => 'Construction and Joinery Section', 'location' => 'Kiritimati', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 20, 'uuid' => (string) Str::uuid(), 'name' => 'Civil and Technical Section', 'location' => 'Kiritimati', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 20,  'uuid' => (string) Str::uuid(),'name' => 'Quality and Inspection Unit', 'location' => 'Kiritimati', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 20,  'uuid' => (string) Str::uuid(),'name' => 'Water Sanitation Division', 'location' => 'Kiritimati', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 20,  'uuid' => (string) Str::uuid(),'name' => 'Energy Planning Division', 'location' => 'Kiritimati', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 20,  'uuid' => (string) Str::uuid(),'name' => 'Housing Division', 'location' => 'Kiritimati', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 20,  'uuid' => (string) Str::uuid(),'name' => 'Solar Salt', 'location' => 'Kiritimati', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 20,  'uuid' => (string) Str::uuid(),'name' => 'Heavy Machinery and Mechanical Division', 'location' => 'Kiritimati', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 20,  'uuid' => (string) Str::uuid(),'name' => 'Supernumerary Posts', 'location' => 'Kiritimati', 'created_at' => now(), 'updated_at' => now(),],

            // MWYSSA
            ['organisation_id' => 21,  'uuid' => (string) Str::uuid(),'name' => 'Headquarters', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 21,  'uuid' => (string) Str::uuid(),'name' => 'Accounts Section', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 21,  'uuid' => (string) Str::uuid(),'name' => 'Women Development Division', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 21,  'uuid' => (string) Str::uuid(),'name' => 'Social Welfare Division', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 21,  'uuid' => (string) Str::uuid(),'name' => 'Welfare and Counselling Unit', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 21,  'uuid' => (string) Str::uuid(),'name' => 'Informations and Public Relations unit', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 21,  'uuid' => (string) Str::uuid(),'name' => 'Sports Development Unit', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 21,  'uuid' => (string) Str::uuid(),'name' => 'Youth Development Unit', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 21,  'uuid' => (string) Str::uuid(),'name' => 'NGO Development Unit', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 21,  'uuid' => (string) Str::uuid(),'name' => 'Elderly', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 21,  'uuid' => (string) Str::uuid(),'name' => 'Disability Inclusion Division', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 21,  'uuid' => (string) Str::uuid(),'name' => 'Kiritimati Branch', 'location' => 'Kiritimati', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 21,  'uuid' => (string) Str::uuid(),'name' => 'Supernumerary Posts', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],

            // MOJ
            ['organisation_id' => 22,  'uuid' => (string) Str::uuid(),'name' => 'Administration and Policy Division', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 22,  'uuid' => (string) Str::uuid(),'name' => 'Office of the Superintendent', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 22,  'uuid' => (string) Str::uuid(),'name' => 'Office of the Registrar General', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 22,  'uuid' => (string) Str::uuid(),'name' => 'Human Rights Division', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 22,  'uuid' => (string) Str::uuid(),'name' => 'Office of the Public Legal Services', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 22,  'uuid' => (string) Str::uuid(),'name' => 'Information Technology Division', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 22,  'uuid' => (string) Str::uuid(),'name' => 'Supernumerary Posts', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            
            // LC
            ['organisation_id' => 23,  'uuid' => (string) Str::uuid(),'name' => 'Headquarter', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            ['organisation_id' => 23,  'uuid' => (string) Str::uuid(),'name' => 'Supernumerary Posts', 'location' => 'Bairiki', 'created_at' => now(), 'updated_at' => now(),],
            
        ]);

    }
}
