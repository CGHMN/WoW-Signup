<?php

/*
WoW Signup Page - A PHP Signup page for CMaNGOS-based WoW servers.
Copyright (C) 2026 Logan C. et al. loganius@cghmn.org

This program is free software: you can redistribute it and/or modify it under
the terms of the GNU General Public License as published by the Free Software
Foundation, either version 3 of the License, or (at your option) any later
version.

This program is distributed in the hope that it will be useful, but WITHOUT ANY
WARRANTY; without even the implied warranty of  MERCHANTABILITY or FITNESS FOR
A PARTICULAR PURPOSE. See the GNU General Public License for more details.

You should have received a copy of the GNU General Public License along with
this program.  If not, see <http://www.gnu.org/licenses/>.
*/

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Form\SignupType;

final class SignupController extends AbstractController
{
    #[Route('/', name: 'app.signup')]
    public function index(Request $request): Response {
        // Create & handle the signup form.
        $form = $this->createForm(SignupType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Prepare the RPC
            $client = new \SoapClient(NULL, [
                'location' => $this->getParameter('app.mangosd'),
                'uri' => 'urn:MaNGOS',
                'style' => SOAP_RPC,
                'login' => $this->getParameter('app.mangosdUser'),
                'password' => $this->getParameter('app.mangosdPass'),
            ]);

            $username = $form->get('username')->getData();
            $password = $form->get('password')->getData();
            try {
                /*
                In the regex we trust
                to stop users including quotation marks in usernames/passwords.
                */
                /*
                I have a sneaking suspicion that if someone tries to
                create an account with a conflicting username,
                it'll return a message rather than throwing an error.
                If that turns out to be the case, that'll be fun to parse!
                */
                $result = $client->executeCommand(new \SoapParam(
                    "account create \"$username\" \"$password\"", 
                    'command'
                ));
                $this->addFlash('notice',
                    'Your account was created successfully!');
                return $this->redirect($request->getUri());
            } catch (\Exception $e) {
                $this->addFlash('notice',
                    'Unfortunately, the following error occured ' . 
                    'while processing your request:');
                $this->addFlash('error', $e->getMessage());
                // A bit of a hack.
                $this->addFlash('error', 
                    'Please ensure your username isn\'t already in use.');
                return $this->redirect($request->getUri());
            }
        }

        return $this->render('signup/index.html.twig', [
            'form' => $form,
        ]);
    }
}
