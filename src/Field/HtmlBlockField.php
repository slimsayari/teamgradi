<?php
namespace App\Field;

use EasyCorp\Bundle\EasyAdminBundle\Contracts\Field\FieldInterface;
use EasyCorp\Bundle\EasyAdminBundle\Field\FieldTrait;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;

final class HtmlBlockField implements FieldInterface
{
    use FieldTrait;

    /**
     * @param string|false|null $label
     */
    public static function new(string $propertyName, $label = null): self
    {
        return (new self())
            ->setProperty('htmlContent')
            ->setTemplatePath('admin/field/html_block.html.twig')
            ->setLabel(false)
            ->setFormTypeOption('block_prefix', 'html_block')
            ->setCustomOption('htmlContent', 'aaa');
    }
}