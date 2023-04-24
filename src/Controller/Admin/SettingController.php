<?php


namespace App\Controller\Admin;


use App\Entity\Setting;
use App\Form\Setting\MailType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class SettingController extends AbstractController

{
    #[Route(path: '/admin/setting', name: 'admin_setting')]
    public function index(Request $request, EntityManagerInterface $entityManager): Response
    {
        $formSettingMail = $this->mailSettingHandler($request, $entityManager);
        return $this->render('admin/setting/index.html.twig', [
            'formSettingMail' => $formSettingMail->createView()
        ]);
    }


    private function mailSettingHandler($request,$entityManager){
        $setting = $this->getParameter('setting');
        $settingMail = $setting['mail'];
        $settingMailformBuilder = $this->createFormBuilder();
        foreach ($settingMail as $key => $class_name) {
            $settingMailformBuilder->add($key, $class_name);
        }
        $formSettingMail = $settingMailformBuilder->getForm();
        $data = [];
        foreach ($settingMail as $key => $class_name) {
            $metaData = $entityManager->getRepository(Setting::class)->findOneBy(['metaKey' => $key]);
            if($metaData){
                $data[$key]= $metaData->getMetaValue();
            }
        }
        $formSettingMail->setData($data);
        $formSettingMail->handleRequest($request);

        if ($formSettingMail->isSubmitted() && $formSettingMail->isValid()) {
            $data = $formSettingMail->getData();
            foreach ($settingMail as $key => $class_name) {
                $metaData = $entityManager->getRepository(Setting::class)->findOneBy(['metaKey' => $key]);
                if(!$metaData){
                    $metaData =  new Setting();
                    $metaData->setMetaKey($key);
                }
                $metaData->setMetaValue($formSettingMail->get($key)->getData());
                $entityManager->persist($metaData);
            }
            $entityManager->flush();
        }
        return $formSettingMail;
    }

}