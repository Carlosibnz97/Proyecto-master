<?php

namespace App\Controller\Admin;

use App\Entity\Proyectos;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;

class ProyectosCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Proyectos::class;
    }

    /*
    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id'),
            TextField::new('title'),
            TextEditorField::new('description'),
        ];
    }
    */
}
