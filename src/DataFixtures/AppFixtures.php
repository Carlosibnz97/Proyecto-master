<?php

namespace App\DataFixtures;

use App\Entity\Comentarios;
use App\Entity\Donaciones;
use App\Entity\Proyectos;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $hasher) {}

    public function load(ObjectManager $manager): void
    {
        // ── USUARIOS ────────────────────────────────────────────────────────────
        $usersData = [
            [
                'email'      => 'admin@benetfico.com',
                'nombre'     => 'Admin',
                'apellidos'  => 'Principal',
                'roles'      => ['ROLE_ADMIN'],
                'password'   => 'admin1234',
                'nacimiento' => '1985-03-15',
                'telefono'   => 612345678,
                'direccion'  => 'Calle Mayor 1',
                'cp'         => 28001,
                'provincia'  => 'Madrid',
                'comunidad'  => 'Comunidad de Madrid',
            ],
            [
                'email'      => 'carlos@example.com',
                'nombre'     => 'Carlos',
                'apellidos'  => 'García López',
                'roles'      => [],
                'password'   => 'usuario1234',
                'nacimiento' => '1990-07-22',
                'telefono'   => 634567890,
                'direccion'  => 'Avenida del Sol 45',
                'cp'         => 41001,
                'provincia'  => 'Sevilla',
                'comunidad'  => 'Andalucía',
            ],
            [
                'email'      => 'maria@example.com',
                'nombre'     => 'María',
                'apellidos'  => 'Rodríguez Martín',
                'roles'      => [],
                'password'   => 'usuario1234',
                'nacimiento' => '1993-11-08',
                'telefono'   => 678901234,
                'direccion'  => 'Paseo de Gracia 88',
                'cp'         => 8007,
                'provincia'  => 'Barcelona',
                'comunidad'  => 'Cataluña',
            ],
            [
                'email'      => 'juan@example.com',
                'nombre'     => 'Juan',
                'apellidos'  => 'Fernández Torres',
                'roles'      => [],
                'password'   => 'usuario1234',
                'nacimiento' => '1988-04-30',
                'telefono'   => 654321987,
                'direccion'  => 'Calle Colón 12',
                'cp'         => 46002,
                'provincia'  => 'Valencia',
                'comunidad'  => 'Comunidad Valenciana',
            ],
            [
                'email'      => 'lucia@example.com',
                'nombre'     => 'Lucía',
                'apellidos'  => 'Sánchez Pérez',
                'roles'      => [],
                'password'   => 'usuario1234',
                'nacimiento' => '1995-09-17',
                'telefono'   => 611223344,
                'direccion'  => 'Gran Vía 5',
                'cp'         => 48001,
                'provincia'  => 'Vizcaya',
                'comunidad'  => 'País Vasco',
            ],
            [
                'email'      => 'pedro@example.com',
                'nombre'     => 'Pedro',
                'apellidos'  => 'Jiménez Ruiz',
                'roles'      => [],
                'password'   => 'usuario1234',
                'nacimiento' => '1982-12-05',
                'telefono'   => 699887766,
                'direccion'  => 'Plaza del Castillo 3',
                'cp'         => 31001,
                'provincia'  => 'Navarra',
                'comunidad'  => 'Comunidad Foral de Navarra',
            ],
        ];

        $users = [];
        foreach ($usersData as $data) {
            $user = new User();
            $user->setEmail($data['email'])
                 ->setNombre($data['nombre'])
                 ->setApellidos($data['apellidos'])
                 ->setRoles($data['roles'])
                 ->setIsVerified(true)
                 ->setFechaNacimiento(new \DateTime($data['nacimiento']))
                 ->setTelefono($data['telefono'])
                 ->setDireccion($data['direccion'])
                 ->setCodigoPostal($data['cp'])
                 ->setProvincia($data['provincia'])
                 ->setComunidad($data['comunidad']);

            $hashed = $this->hasher->hashPassword($user, $data['password']);
            $user->setPassword($hashed);

            $manager->persist($user);
            $users[] = $user;
        }

        // ── PROYECTOS ───────────────────────────────────────────────────────────
        $proyectosData = [
            [
                'nombre'    => 'Huerto Comunitario Sostenible en Madrid',
                'resumen'   => 'Creamos un huerto urbano ecológico para familias en situación de vulnerabilidad en el barrio de Vallecas.',
                'desc'      => 'El proyecto "Huerto Comunitario Sostenible" nace con la misión de proporcionar alimentos frescos y ecológicos a más de 50 familias en riesgo de exclusión social en el barrio de Vallecas, Madrid. Contamos con un terreno cedido por el Ayuntamiento de 500 m² donde instalaremos zonas de cultivo, compostaje y talleres de agricultura ecológica. El objetivo es también ofrecer formación en habilidades agrícolas que permitan a los participantes ser más autosuficientes. Los fondos recaudados se destinarán a la compra de semillas, herramientas, instalación de riego por goteo y construcción de un almacén. Con tu ayuda podemos transformar un espacio vacío en un motor de cambio social y ambiental.',
                'imagen'    => 'huerto.jpg',
                'objetivo'  => 8000,
                'recaudado' => 3200,
                'fecha_fin' => '+6 months',
                'creador'   => 1,
            ],
            [
                'nombre'    => 'Biblioteca Móvil para Zonas Rurales',
                'resumen'   => 'Una furgoneta biblioteca que llevará libros y recursos educativos a los municipios más pequeños de Castilla y León.',
                'desc'      => 'Miles de niños y jóvenes en municipios rurales no tienen acceso a una biblioteca cercana. Nuestro proyecto convierte una furgoneta en una biblioteca móvil completamente equipada que visitará cada semana más de 20 pueblos de menos de 500 habitantes en Castilla y León. La unidad móvil contará con más de 2.000 títulos entre libros infantiles, juveniles y de adultos, además de tablets para acceso a recursos digitales. Organizaremos también cuentacuentos, clubes de lectura y talleres creativos. Los fondos servirán para acondicionar el vehículo, adquirir los libros y cubrir los gastos de desplazamiento durante el primer año de funcionamiento.',
                'imagen'    => 'biblioteca.jpg',
                'objetivo'  => 15000,
                'recaudado' => 9400,
                'fecha_fin' => '+4 months',
                'creador'   => 2,
            ],
            [
                'nombre'    => 'Refugio de Animales "Segunda Oportunidad"',
                'resumen'   => 'Ampliamos nuestro refugio de animales abandonados para acoger a más perros y gatos y facilitar su adopción.',
                'desc'      => 'El refugio "Segunda Oportunidad" acoge actualmente más de 80 animales abandonados en condiciones dignas pero con capacidad al límite. Necesitamos ampliar nuestras instalaciones para poder dar cobijo a 40 animales más, mejorar el área veterinaria y crear espacios de socialización que faciliten la adopción. El proyecto incluye la construcción de 10 nuevos habitáculos, renovación de la clínica veterinaria interna, instalación de cámaras de seguridad y creación de un área de juegos exterior. También destinaremos parte de los fondos a campañas de sensibilización sobre la adopción responsable en escuelas e institutos de la zona.',
                'imagen'    => 'refugio.jpg',
                'objetivo'  => 12000,
                'recaudado' => 12000,
                'fecha_fin' => '+1 month',
                'creador'   => 3,
            ],
            [
                'nombre'    => 'Centro de Reciclaje Creativo para Jóvenes',
                'resumen'   => 'Un espacio taller donde jóvenes aprenden a crear arte y objetos útiles a partir de materiales reciclados.',
                'desc'      => 'El "Centro de Reciclaje Creativo" será un espacio abierto para jóvenes de entre 12 y 25 años donde aprenderán técnicas de upcycling, diseño sostenible y emprendimiento a través de talleres prácticos. Los participantes transformarán residuos (palés, botellas, ropa usada, electrodomésticos averiados) en objetos artísticos y funcionales que posteriormente podrán vender en mercadillos solidarios. El proyecto fomenta la creatividad, el respeto por el medio ambiente y las habilidades laborales. Los fondos se destinarán al alquiler del local durante el primer año, equipamiento de los talleres, materiales y contratación de dos monitores especializados.',
                'imagen'    => 'reciclaje.jpg',
                'objetivo'  => 20000,
                'recaudado' => 6500,
                'fecha_fin' => '+8 months',
                'creador'   => 4,
            ],
            [
                'nombre'    => 'Clases de Apoyo Escolar para Niños en Riesgo',
                'resumen'   => 'Proporcionamos clases de refuerzo gratuitas a niños de familias vulnerables para reducir el fracaso escolar.',
                'desc'      => 'El fracaso escolar afecta de manera desproporcionada a los niños de familias con menos recursos. Nuestro programa ofrece clases de apoyo escolar gratuitas en matemáticas, lengua, inglés y ciencias a 60 niños de entre 6 y 16 años en situación de vulnerabilidad social. Contamos con voluntarios universitarios supervisados por profesores titulados. Además, implementaremos un sistema de tutorías personalizadas y talleres de hábitos de estudio para las familias. Los fondos recaudados cubrirán el alquiler del espacio, materiales didácticos, impresión de recursos educativos y la coordinación del programa durante dos cursos escolares.',
                'imagen'    => 'apoyo_escolar.jpg',
                'objetivo'  => 5000,
                'recaudado' => 4100,
                'fecha_fin' => '+3 months',
                'creador'   => 5,
            ],
            [
                'nombre'    => 'Paneles Solares para Escuelas en África',
                'resumen'   => 'Instalamos paneles solares en tres escuelas rurales de Mozambique para que los niños puedan estudiar con luz.',
                'desc'      => 'En muchas zonas rurales de Mozambique, las escuelas no tienen acceso a electricidad, lo que impide dar clases al atardecer o utilizar ordenadores y proyectores con fines educativos. Nuestro proyecto instala paneles solares fotovoltaicos en tres centros educativos rurales que dan servicio a más de 800 estudiantes. La energía obtenida también alimentará puntos de carga de dispositivos y una pequeña sala de informática con ordenadores reacondicionados. El proyecto se realiza en colaboración con organizaciones locales y garantiza el mantenimiento del sistema durante cinco años. Con tu donación darás a estos niños la oportunidad de seguir aprendiendo más allá del ocaso.',
                'imagen'    => 'paneles_solares.jpg',
                'objetivo'  => 25000,
                'recaudado' => 11700,
                'fecha_fin' => '+10 months',
                'creador'   => 6,
            ],
        ];

        $proyectos = [];
        foreach ($proyectosData as $pData) {
            $p = new Proyectos();
            $p->setNombre($pData['nombre'])
              ->setResumen($pData['resumen'])
              ->setDescripcion($pData['desc'])
              ->setImagen($pData['imagen'])
              ->setObjetivo($pData['objetivo'])
              ->setRecaudado($pData['recaudado'])
              ->setFechaFin(new \DateTime($pData['fecha_fin']))
              ->setCreador($users[$pData['creador'] - 1]);

            $manager->persist($p);
            $proyectos[] = $p;
        }

        // ── DONACIONES ──────────────────────────────────────────────────────────
        $donacionesData = [
            ['cantidad' => 50,  'aceptado' => true,  'proyecto' => 0, 'donante' => 1],
            ['cantidad' => 100, 'aceptado' => true,  'proyecto' => 0, 'donante' => 2],
            ['cantidad' => 200, 'aceptado' => true,  'proyecto' => 0, 'donante' => 4],
            ['cantidad' => 500, 'aceptado' => true,  'proyecto' => 1, 'donante' => 0],
            ['cantidad' => 300, 'aceptado' => true,  'proyecto' => 1, 'donante' => 3],
            ['cantidad' => 150, 'aceptado' => false, 'proyecto' => 1, 'donante' => 5],
            ['cantidad' => 250, 'aceptado' => true,  'proyecto' => 2, 'donante' => 1],
            ['cantidad' => 999, 'aceptado' => true,  'proyecto' => 2, 'donante' => 4],
            ['cantidad' => 75,  'aceptado' => true,  'proyecto' => 3, 'donante' => 2],
            ['cantidad' => 120, 'aceptado' => true,  'proyecto' => 3, 'donante' => 5],
            ['cantidad' => 80,  'aceptado' => true,  'proyecto' => 4, 'donante' => 3],
            ['cantidad' => 400, 'aceptado' => true,  'proyecto' => 5, 'donante' => 1],
            ['cantidad' => 600, 'aceptado' => true,  'proyecto' => 5, 'donante' => 2],
            ['cantidad' => 200, 'aceptado' => false, 'proyecto' => 5, 'donante' => 3],
        ];

        foreach ($donacionesData as $dData) {
            $d = new Donaciones();
            $d->setCantidad($dData['cantidad'])
              ->setAceptado($dData['aceptado'])
              ->setDestino($proyectos[$dData['proyecto']])
              ->setDonante($users[$dData['donante']]);
            $manager->persist($d);
        }

        // ── COMENTARIOS ─────────────────────────────────────────────────────────
        $comentariosData = [
            [
                'texto'     => '¡Qué proyecto tan necesario! Vivo en Vallecas y conozco la situación de muchas familias del barrio. Ojalá lleguen al objetivo pronto.',
                'fecha'     => '-10 days',
                'proyecto'  => 0,
                'autor'     => 2,
                'verificado'=> true,
            ],
            [
                'texto'     => 'He donado 100€ con mucho gusto. Sigan adelante, este tipo de iniciativas son las que hacen falta en nuestras ciudades.',
                'fecha'     => '-8 days',
                'proyecto'  => 0,
                'autor'     => 3,
                'verificado'=> true,
            ],
            [
                'texto'     => 'Proyecto fantástico. Mi pueblo no tiene biblioteca y los niños no tienen donde leer. ¡Mucho ánimo!',
                'fecha'     => '-15 days',
                'proyecto'  => 1,
                'autor'     => 4,
                'verificado'=> true,
            ],
            [
                'texto'     => 'Yo soy maestro en una zona rural y sé perfectamente lo importante que es este proyecto. Compartido con todos mis contactos.',
                'fecha'     => '-12 days',
                'proyecto'  => 1,
                'autor'     => 5,
                'verificado'=> true,
            ],
            [
                'texto'     => '¡Gracias a todos los donantes! Hemos alcanzado el objetivo. Estos animalitos tendrán una segunda oportunidad gracias a vuestro generoso apoyo.',
                'fecha'     => '-5 days',
                'proyecto'  => 2,
                'autor'     => 1,
                'verificado'=> true,
            ],
            [
                'texto'     => 'Me parece una idea brillante. La economía circular es el futuro y que los jóvenes la aprendan así es maravilloso.',
                'fecha'     => '-20 days',
                'proyecto'  => 3,
                'autor'     => 0,
                'verificado'=> true,
            ],
            [
                'texto'     => 'Tengo un sobrino que podría beneficiarse de este programa. ¿Cómo puedo inscribirle? ¡Ánimo con la recaudación!',
                'fecha'     => '-7 days',
                'proyecto'  => 4,
                'autor'     => 2,
                'verificado'=> false,
            ],
            [
                'texto'     => 'He donado porque creo firmemente que la educación es la mejor inversión. Que ningún niño se quede atrás por falta de medios.',
                'fecha'     => '-3 days',
                'proyecto'  => 4,
                'autor'     => 4,
                'verificado'=> true,
            ],
            [
                'texto'     => 'Conozco este proyecto de cerca, fui voluntario en Mozambique. Puedo confirmar que la necesidad es real y el equipo es serio y comprometido.',
                'fecha'     => '-30 days',
                'proyecto'  => 5,
                'autor'     => 3,
                'verificado'=> true,
            ],
            [
                'texto'     => 'La energía solar es el camino. Invertir en educación y energía limpia al mismo tiempo es una apuesta segura por el futuro del planeta.',
                'fecha'     => '-25 days',
                'proyecto'  => 5,
                'autor'     => 5,
                'verificado'=> true,
            ],
        ];

        foreach ($comentariosData as $cData) {
            $c = new Comentarios();
            $c->setTexto($cData['texto'])
              ->setFecha(new \DateTime($cData['fecha']))
              ->setProyectoDestino($proyectos[$cData['proyecto']])
              ->setAutor($users[$cData['autor']])
              ->setVerificado($cData['verificado']);
            $manager->persist($c);
        }

        $manager->flush();
    }
}
