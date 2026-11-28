<?php
// ─────────────────────────────────────────────────────────
// database/seeders/DatabaseSeeder.php
// ─────────────────────────────────────────────────────────
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── 1. Types de chambre ──────────────────────────
        DB::table('type_chambre')->insertOrIgnore([
            ['libelle'=>'Simple',    'description'=>'Chambre simple élégante',          'capacite'=>1, 'prix_base'=>800,  'image_url'=>'simple.jpg'],
            ['libelle'=>'Double',    'description'=>'Chambre double avec vue jardin',   'capacite'=>2, 'prix_base'=>1200, 'image_url'=>'double.jpg'],
            ['libelle'=>'Suite',     'description'=>'Suite luxueuse avec salon privé',  'capacite'=>2, 'prix_base'=>2500, 'image_url'=>'suite.jpg'],
            ['libelle'=>'Familiale', 'description'=>'Chambre familiale spacieuse',      'capacite'=>4, 'prix_base'=>1800, 'image_url'=>'familiale.jpg'],
            ['libelle'=>'Penthouse', 'description'=>'Penthouse avec terrasse panoramique','capacite'=>2,'prix_base'=>5000,'image_url'=>'penthouse.jpg'],
        ]);

        // ── 2. Équipements ───────────────────────────────
        DB::table('equipements')->insertOrIgnore([
            ['libelle'=>'WiFi Haut Débit'],
            ['libelle'=>'Climatisation'],
            ['libelle'=>'Télévision 4K'],
            ['libelle'=>'Minibar'],
            ['libelle'=>'Jacuzzi'],
            ['libelle'=>'Terrasse Privée'],
        ]);

        // ── 3. Utilisateurs ──────────────────────────────
        $adminId = DB::table('utilisateurs')->insertGetId([
            'nom_utilisateur' => 'admin',
            'mot_de_passe'    => Hash::make('admin123'),
            'role'            => 'admin',
            'created_at'      => now(),
        ]);

        DB::table('utilisateurs')->insert([
            'nom_utilisateur' => 'reception',
            'mot_de_passe'    => Hash::make('hotel2024'),
            'role'            => 'receptionniste',
            'created_at'      => now(),
        ]);

        // ── 4. Employé admin ─────────────────────────────
        DB::table('employes')->insert([
            'id_user'       => $adminId,
            'nom'           => 'Benali',
            'prenom'        => 'Youssef',
            'poste'         => 'manager',
            'email'         => 'y.benali@hotel-lumiere.ma',
            'date_embauche' => '2020-01-15',
            'created_at'    => now(),
        ]);

        // ── 5. Chambres ──────────────────────────────────
        $types = DB::table('type_chambre')->pluck('id_type', 'libelle');

        $chambres = [
            ['numero'=>'101','id_type'=>$types['Simple'],    'etage'=>1,'statut'=>'libre'],
            ['numero'=>'102','id_type'=>$types['Simple'],    'etage'=>1,'statut'=>'libre'],
            ['numero'=>'103','id_type'=>$types['Double'],    'etage'=>1,'statut'=>'libre'],
            ['numero'=>'201','id_type'=>$types['Double'],    'etage'=>2,'statut'=>'occupée'],
            ['numero'=>'202','id_type'=>$types['Suite'],     'etage'=>2,'statut'=>'libre'],
            ['numero'=>'203','id_type'=>$types['Suite'],     'etage'=>2,'statut'=>'libre'],
            ['numero'=>'301','id_type'=>$types['Familiale'], 'etage'=>3,'statut'=>'libre'],
            ['numero'=>'302','id_type'=>$types['Familiale'], 'etage'=>3,'statut'=>'en nettoyage'],
            ['numero'=>'401','id_type'=>$types['Penthouse'], 'etage'=>4,'statut'=>'libre'],
            ['numero'=>'402','id_type'=>$types['Penthouse'], 'etage'=>4,'statut'=>'libre'],
        ];
        foreach ($chambres as $c) {
            DB::table('chambres')->insert(array_merge($c, ['created_at'=>now(),'updated_at'=>now()]));
        }

        // ── 6. Équipements par chambre ───────────────────
        $chambreIds = DB::table('chambres')->pluck('id_chambre');
        $equipIds   = DB::table('equipements')->pluck('id_equipement');

        foreach ($chambreIds as $cId) {
            foreach ($equipIds->take(3) as $eId) {
                DB::table('chambre_equipements')->insert(['id_chambre'=>$cId,'id_equipement'=>$eId]);
            }
            $chambre = DB::table('chambres')->where('id_chambre', $cId)->first();
            if (in_array($chambre->id_type, [$types['Suite'], $types['Penthouse']])) {
                foreach ($equipIds->skip(3) as $eId) {
                    DB::table('chambre_equipements')->insertOrIgnore(['id_chambre'=>$cId,'id_equipement'=>$eId]);
                }
            }
        }

        // ── 7. Restaurant ────────────────────────────────
        $plats = [
            ['Harira Royale','Entrée',65],
            ['Briouates au Chèvre','Entrée',75],
            ['Salade de Chèvre Chaud','Entrée',80],
            ['Tajine Agneau Pruneaux','Plat principal',185],
            ['Pastilla au Pigeon','Plat principal',220],
            ['Mérou en Chermoula','Plat principal',195],
            ['Couscous Royal','Plat principal',165],
            ['Chich Taouk Grillé','Plat principal',145],
            ['Pastilla au Lait','Dessert',65],
            ['Crème Brûlée Argan','Dessert',70],
            ['Cornes de Gazelle','Dessert',55],
            ['Thé à la Menthe Royale','Boisson',35],
            ['Jus d\'Orange Frais','Boisson',40],
            ['Smoothie Arganier','Boisson',55],
        ];
        foreach ($plats as [$nom, $cat, $prix]) {
            DB::table('restaurant')->insert(['nom_plat'=>$nom,'categorie'=>$cat,'prix'=>$prix,'disponibilite'=>true,'created_at'=>now()]);
        }

        // ── 8. Café ──────────────────────────────────────
        $boissons = [
            ['Espresso Signature','Petit',25],
            ['Café Latte','Moyen',40],
            ['Cappuccino Maison','Moyen',45],
            ['Café Glacé','Grand',55],
            ['Chocolat Chaud','Moyen',50],
            ['Thé Vert Menthe','Grand',35],
        ];
        foreach ($boissons as [$nom, $taille, $prix]) {
            DB::table('cafe')->insert(['nom_boisson'=>$nom,'taille'=>$taille,'prix'=>$prix,'disponibilite'=>true,'created_at'=>now()]);
        }

        // ── 9. Services extras ───────────────────────────
        $services = [
            ['Spa Premium (2h)', 450, 'Accès complet hamam, jacuzzi, soins signature'],
            ['Parking Voiturier', 120, 'Service voiturier 24h/24'],
            ['Blanchisserie Express', 80, 'Retour en 4h garanti'],
            ['Petit-déjeuner Panoramique', 160, 'Buffet prestige avec vue sur la médina'],
            ['Transfer Aéroport', 350, 'Véhicule de luxe avec chauffeur'],
            ['Bouquet de Bienvenue', 200, 'Fleurs fraîches et champagne à l\'arrivée'],
        ];
        foreach ($services as [$lib, $prix, $desc]) {
            DB::table('services_extras')->insert(['libelle'=>$lib,'prix'=>$prix,'description'=>$desc,'disponibilite'=>true,'created_at'=>now()]);
        }
    }
}
