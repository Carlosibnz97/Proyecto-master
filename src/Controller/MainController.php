<?php

namespace App\Controller;

use App\Entity\Comentarios;
use App\Entity\Donaciones;
use App\Entity\Pago;
use App\Entity\Proyectos;
use App\Form\ComentariosType;
use App\Form\ContactoType;
use App\Form\DonacionesType;
use App\Form\PagoType;
use App\Form\ProyectosType;
use App\Form\RoleType;
use App\Form\UserType;
use App\Repository\ComentariosRepository;
use App\Repository\ContactoRepository;
use App\Repository\DonacionesRepository;
use App\Repository\ProyectosRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Twig\Mime\NotificationEmail;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\Notifier\Notification\Notification;
use Symfony\Component\Notifier\NotifierInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;


class MainController extends AbstractController
{
    #[Route('/proyectos/{id}', name: 'app_mostrar_proyecto_id')]
    public function mostrarDetalles(string $id, ProyectosRepository $proyectosRepository, ComentariosRepository $comentariosRepository, request $request, EntityManagerInterface $entityManager, MailerInterface $mailer, NotifierInterface $notifier): Response
    {
        $comentario = new Comentarios();
        $form = $this->createForm(ComentariosType::class, $comentario);
        $form->handleRequest($request);
        $user = $this->getUser();

        if ($form->isSubmitted() && $form->isValid()) {
            $comentario->setAutor($user);
            $comentario->setFecha(new \DateTime('now'));
            $comentario->setVerificado(false);
            $comentario->setProyectoDestino($proyectosRepository->findOneBy(array('id' => $id)));
            $entityManager->persist($comentario);
            $entityManager->flush();

            $notifier->send(new Notification('Gracias por tu comentario, sera publicado después de la moderación', ['browser']));

            $email = (new TemplatedEmail())
                ->from('Carlos@benetfico.live')
                ->to($comentario->getProyectoDestino()->getCreador()->getEmail())
                ->subject('Nuevo comentario')
                ->htmlTemplate('mail/comentarios_mail.html.twig')
                ->context([
                    'comentario' => $comentario,
                ]);
            $mailer->send($email);

            return $this->redirectToRoute('app_mostrar_proyecto_id', [
                'id' => $id,
            ]);

        }

        $donacion = new Donaciones();
        $form2 = $this->createForm(DonacionesType::class, $donacion);
        $form2->handleRequest($request);

        if ($form2->isSubmitted() && $form2->isValid()) {
            $donacion->setDestino($proyectosRepository->findOneBy(array('id' => $id)));
            $donacion->setAceptado(false);
            $donacion->setDonante($user);

            $entityManager->persist($donacion);
            $entityManager->flush();

            $notifier->send(new Notification('Gracias por tu colaboración!!', ['browser']));

            // redirigir a app_verificar_pago
            return $this->redirectToRoute('app_verificar_donaciones', [
                'id' => $donacion->getId(),
            ]);
        } else if ($form2->isSubmitted() && !$form2->isValid()) {
            $notifier->send(new Notification('No se ha podido realizar la donación', ['browser']));
        }

        return $this->render('main/mostrar_proyectos_id.html.twig', [
            'DonacionesType' => $form2->createView(),
            'ComentariosType' => $form->createView(),
            'comentarios' => $comentariosRepository->findAll(),
            'proyectos' => $proyectosRepository->findBy(array('id' => $id)),
        ]);
    }

    #[Route('/', name: 'app_index')]
    public function index(ProyectosRepository $proyectosRepository, DonacionesRepository $donacionesRepository): Response
    {
        return $this->render('main/index.html.twig', [
            'proyectos' => $proyectosRepository->findAll(),
            'donaciones' => $donacionesRepository->findAll()
        ]);
    }

    #[Route('/crear_proyecto', name: 'app_crear_proyecto')]
    public function form(request $request, EntityManagerInterface $entityManager): Response
    {
        #proyectos
        $proyecto = new Proyectos();
        $form = $this->createForm(ProyectosType::class, $proyecto);
        $form->handleRequest($request);
        $user = $this->getUser();

        if ($form->isSubmitted() && $form->isValid()) {
            #crear proyecto
            if ($photo = $form['Imagen']->getData()) {
                $filename = bin2hex(random_bytes(6)) . '.' . $photo->guessExtension();
                try {
                    $PhotoDir = $this->getParameter('kernel.project_dir') . '/public/uploads';
                    $photo->move($PhotoDir, $filename);
                } catch (FileException $e) {
                    // unable to upload the photo, give up
                }
                $proyecto->setImagen($filename);
            }
            $proyecto->setCreador($user);
            $entityManager->persist($proyecto);
            $entityManager->flush();
            return $this->redirectToRoute('app_mostrar_proyecto_id', [
                'id' => $proyecto->getId(),
            ]);
        }

        #mostrar vista
        return $this->render('main/form_proyectos.html.twig', [
            'ProyectosType' => $form->createView(),
        ]);
    }

    #Mostrar proyectos
    #[Route('/proyectos', name: 'app_mostrar_proyecto')]
    public function mostrarProyectos(ProyectosRepository $proyectosRepository, ComentariosRepository $comentariosRepository, request $request, EntityManagerInterface $entityManager): Response
    {
        return $this->render('main/mostrar_proyectos.html.twig', [
            'proyectos' => $proyectosRepository->findAll(),
        ]);
    }

    #Mostrar detalles de un proyecto
    public function mostrarDetalles2(string $id, ProyectosRepository $proyectosRepository, ComentariosRepository $comentariosRepository, request $request, EntityManagerInterface $entityManager, NotifierInterface $notifier, DonacionesRepository $donacionesRepository): Response
    {
        #comentarios
        $comentario = new Comentarios();
        $form = $this->createForm(ComentariosType::class, $comentario);
        $form->handleRequest($request);
        $user = $this->getUser();

        if ($form->isSubmitted() && $form->isValid()) {
            #crear comentario
            $comentario->setAutor($user);
            $comentario->setVerificado(false);
            $comentario->setFecha(new \DateTime('now'));
            $comentario->setProyectoDestino($proyectosRepository->findOneBy(array('id' => $id)));
            $entityManager->persist($comentario);
            $entityManager->flush();

            $notifier->send(new Notification('Thank you for the feedback; your comment will be posted after moderation.', ['browser']));
            return $this->redirectToRoute('app_login');
        }


        #donaciones
        $donacion = new Donaciones();
        $form2 = $this->createForm(DonacionesType::class, $donacion);
        $form2->handleRequest($request);

        if ($form2->isSubmitted() && $form2->isValid()) {
            #crear donacion
            $donacion->setDestino($proyectosRepository->findOneBy(array('id' => $id)));
            $donacion->setDonante($user);
            $entityManager->persist($donacion);
            $entityManager->flush();

            #sumar donacion a la cantidad recaudada del proyecto
            /*$proyecto = $proyectosRepository->findOneBy(array('id' => $id));
            $donaciones = $proyecto->getDonaciones();
            $recaudado = 0;
            foreach ($donaciones as $donacion) {
                $recaudado += $donacion->getCantidad();
            }
            $proyecto->setRecaudado($recaudado);
            $entityManager->persist($proyecto);
            $entityManager->flush();*/

            return $this->redirectToRoute('app_verificar_donaciones', ['id' => $donacion->getId(), 'proyecto' => $id]);
        }

        return $this->render('main/mostrar_proyectos_id.html.twig', [
            'DonacionesType' => $form2->createView(),
            'ComentariosType' => $form->createView(),
            'comentarios' => $comentariosRepository->findAll(),
            'donaciones' => $donacionesRepository->findAll(),
            'proyectos' => $proyectosRepository->findBy(array('id' => $id)),
        ]);
    }

    #Mostar proyectos creados por el usuario
    #[Route('/mis_proyectos', name: 'app_mostrar_mis_proyectos')]
    public function mostrarMisProyectos(ProyectosRepository $proyectosRepository): Response
    {
        $user = $this->getUser();
        return $this->render('main/mostrar_mis_proyectos.html.twig', [
            'proyectos' => $proyectosRepository->findBy(array('creador' => $user)),
        ]);
    }

    #administrar proyectos creados por el usuario
    #[Route('/mis_proyectos/{id}/administrar', name: 'app_administrar_mis_proyectos')]
    public function administrarMisProyectos(string $id, ProyectosRepository $proyectosRepository, request $request, EntityManagerInterface $entityManager, ComentariosRepository $comentariosRepository, NotifierInterface $notifier): Response
    {
        $proyecto = $proyectosRepository->findOneBy(array('id' => $id));
        $form = $this->createForm(ProyectosType::class, $proyecto);
        $form->handleRequest($request);
        $user = $this->getUser();

        if ($form->isSubmitted() && $form->isValid()) {
            #editar proyecto
            $notifier->send(new Notification('Poryecto editado.', ['browser']));
            $entityManager->persist($proyecto);
            $entityManager->flush();
            return $this->redirectToRoute('app_index');
        }

        return $this->render('main/administrar_mis_proyectos.html.twig', [
            'ProyectosType' => $form->createView(),
            'proyectos' => $proyectosRepository->findBy(array('id' => $id)),
            'comentarios' => $comentariosRepository->findAll(),
        ]);
    }

    #verificar comentarios
    #[Route('/verificar/{id}', name: 'app_verificar_comentarios')]
    public function verificarComentarios(string $id, ComentariosRepository $comentariosRepository, EntityManagerInterface $entityManager, MailerInterface $mailer, NotifierInterface $notifier): Response
    {
        $comentario = $comentariosRepository->findOneBy(array('id' => $id));
        $comentario->setVerificado(true);
        $entityManager->persist($comentario);
        $entityManager->flush();
        $notifier->send(new Notification('Comentario verificado.', ['browser']));

        $email = (new TemplatedEmail())
            ->from('Carlos@benetfico.live')
            ->to($comentario->getAutor()->getEmail())
            ->subject('Comentario aceptado')
            ->htmlTemplate('mail/comentario_aceptado_mail.html.twig')
            ->context([
                'comentario' => $comentario,
            ]);
        $mailer->send($email);

        return $this->redirectToRoute('app_administrar_mis_proyectos', ['id' => $comentario->getProyectoDestino()->getId()]);
    }

    #desverificar comentarios
    #[Route('/desverificar/{id}', name: 'app_desverificar_comentarios')]
    public function desverificarComentarios(string $id, ComentariosRepository $comentariosRepository, EntityManagerInterface $entityManager, NotifierInterface $notifier): Response
    {
        $comentario = $comentariosRepository->findOneBy(array('id' => $id));
        $comentario->setVerificado(false);
        $entityManager->persist($comentario);
        $entityManager->flush();
        $notifier->send(new Notification('Comentario desverificado.', ['browser']));

        return $this->redirectToRoute('app_administrar_mis_proyectos', ['id' => $comentario->getProyectoDestino()->getId()]);
    }

    #Editar usuario
    #[Route('/usuario/{id}/editar', name: 'app_editar_usuario_id')]
    public function editarUsuario(string $id, UserRepository $userRepository, request $request, EntityManagerInterface $entityManager): Response
    {
        $usuario = $userRepository->findOneBy(array('id' => $id));
        $form = $this->createForm(UserType::class, $usuario);
        $form->handleRequest($request);
        $user = $this->getUser();

        if ($form->isSubmitted() && $form->isValid()) {
            #editar usuario
            $entityManager->persist($usuario);
            $entityManager->flush();
            return $this->redirectToRoute('app_login');
        }

        return $this->render('main/editar_usuario_id.html.twig', [
            'UsuarioType' => $form->createView(),
            'usuario' => $userRepository->findBy(array('id' => $id)),
        ]);
    }


    #Verificar donaciones
    #[Route('/verificar_donaciones/{id}', name: 'app_verificar_donaciones', methods: ['GET', 'POST'])]
    public function verificarDonaciones(string $id, DonacionesRepository $donacionesRepository, request $request, EntityManagerInterface $entityManager, ProyectosRepository $proyectosRepository, MailerInterface $mailer): Response
    {
        $donacion = $donacionesRepository->findOneBy(array('id' => $id));
        $pago = new Pago();
        $form = $this->createForm(PagoType::class, $pago);
        $form->handleRequest($request);


        if ($form->isSubmitted() && $form->isValid()) {
            #editar donacion
            $donacion->setAceptado(true);
            $pago->setDonacion($donacion);
            $entityManager->persist($pago);
            $entityManager->flush();
            $user = $this->getUser();


            $email = (new TemplatedEmail())
                ->from('Carlos@benetfico.com')
                ->to($email = $user->getEmail())
                ->subject('Donacion recibida')
                ->htmlTemplate('mail/donacion.html.twig')
                ->context([
                    'donacion' => $donacion,
                ]);
            $mailer->send($email);

            $email2 = (new TemplatedEmail())
                ->from('Carlos@benetfico.com')
                ->to($email = $donacion->getDestino()->getCreador()->getEmail())
                ->subject('Tu proyecto ha recibido una donación')
                ->htmlTemplate('mail/donacion_2.html.twig')
                ->context([
                    'donacion' => $donacion,
                ]);
            $mailer->send($email2);

            #sumar donacion
            $proyecto = $proyectosRepository->findOneBy(array('id' => $donacion->getDestino()->getId()));
            $donaciones = $proyecto->getDonaciones();
            $recaudado = 0;
            foreach ($donaciones as $donacion) {
                if ($donacion->isAceptado()) {
                    $recaudado += $donacion->getCantidad();
                }
            }
            $proyecto->setRecaudado($recaudado);
            $entityManager->persist($proyecto);
            $entityManager->flush();

            return $this->redirectToRoute('app_mostrar_proyecto_id', ['id' => $donacion->getDestino()->getId()]);

        }

        return $this->render('main/verificar_donaciones.html.twig', [
            'PagoType' => $form->createView(),
            'donaciones' => $donacionesRepository->findBy(array('id' => $id)),
        ]);
    }

    #Dar roles a usuarios
    #[Route('/roles/{id}', name: 'app_roles')]
    public function roles(string $id, UserRepository $userRepository, request $request, EntityManagerInterface $entityManager, NotifierInterface $notifier): Response
    {
        $usuario = $userRepository->findOneBy(array('id' => $id));
        $form = $this->createForm(RoleType::class, $usuario);
        $form->handleRequest($request);
        $user = $this->getUser();

        if ($form->isSubmitted() && $form->isValid()) {
            #editar usuario
            $notifier->send(new Notification('Rol cambiado.', ['browser']));
            $entityManager->persist($usuario);
            $entityManager->flush();
            return $this->redirectToRoute('app_roles', ['id' => $id]);
        }


        return $this->render('main/roles.html.twig', [
            'RoleType' => $form->createView(),
            'usuario' => $userRepository->findBy(array('id' => $id)),
        ]);
    }

    #Mostrar usuarios
    #[Route('/usuarios', name: 'app_usuarios')]
    public function usuarios(UserRepository $userRepository): Response
    {
        return $this->render('main/usuarios.html.twig', [
            'usuarios' => $userRepository->findAll(),
        ]);
    }

    #Solicitar permisos para crear proyectos
    #[Route('/solicitar_permisos', name: 'app_solicitar_permisos')]
    public function solicitarPermisos(NotifierInterface $notifier, MailerInterface $mailer, request $request,): Response
    {
        $user = $this->getUser();
        $email = $user->getEmail();

        $form = $this->createForm(ContactoType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $notifier->send(new Notification('Gracias por tu solicitud, el administrador la revisara en menos de 24 horas', ['browser']));

            $email = (new TemplatedEmail())
                ->from($email)
                ->to('Carlosibnz@gmail.com')
                ->subject('Solicitud de permisos')
                ->htmlTemplate('mail/solicitud_permisos_mail.html.twig')
                ->context([
                    'usuarios' => $user,
                    'contacto' => $form->getData(),
                ]);
            $mailer->send($email);
            return $this->redirectToRoute('app_solicitar_permisos');
        }


        return $this->render('main/contacto.html.twig', [
            'ContactoType' => $form->createView(),
        ]);

    }

}
