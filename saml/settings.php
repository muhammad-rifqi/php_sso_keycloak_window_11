<?php
return [
    'strict' => true,
    'debug' => true,

    'sp' => [
        'entityId' => 'http://localhost/php-saml-app/saml/metadata.php',
        'assertionConsumerService' => [
            'url' => 'http://localhost/php-saml-app/saml/acs.php',
            'binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST'
        ],
        'singleLogoutService' => [
            'url' => 'http://localhost/php-saml-app/saml/logout.php',
            'binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST'
        ],
        'x509cert' => '',
        'privateKey' => '',
    ],

    'idp' => [
        'entityId' => 'http://localhost:8080/realms/myrealm',
        'singleSignOnService' => [
            'url' => 'http://localhost:8080/realms/myrealm/protocol/saml',
        ],
        'singleLogoutService' => [
            'url' => 'http://localhost:8080/realms/myrealm/protocol/saml',
        ],
        'x509cert' => 'MIICnTCCAYUCBgGZZl2uxDANBgkqhkiG9w0BAQsFADASMRAwDgYDVQQDDAdteXJlYWxtMB4XDTI1MDkyMDA5MDIxOVoXDTM1MDkyMDA5MDM1OVowEjEQMA4GA1UEAwwHbXlyZWFsbTCCASIwDQYJKoZIhvcNAQEBBQADggEPADCCAQoCggEBAJ4hHOpSpXWqSl18Iguk9MNsKVd8qTGwZzFHOfCb4EXsKqjaCo4Fu58ed8CC1aAqta+ReNrbS0corWiXRo9pwOKk2Zsz+rBQ5+SkBQNS96rZtBJC13NU4s6x95hK1qM49hBZMOjX7PZhd5ibaiYHT9aY3t6karszeYDsDDNfGc9cYeukT8Hw8kLqLOx3GOP7ltitWAd4nRG1LK4xc/xF+0SULvdLWbaxhNuutEqwBIRrXkW9TbwJOi/h2Vpm9CF7hJ9NRsFkFyj0so9leLV2khqUV/+/ojLK2oEx+YlgHWO/760qFkl8lYJn1JrGDyIUAPEv19zcx2dKw/+v4mYRN5MCAwEAATANBgkqhkiG9w0BAQsFAAOCAQEAEeXkxNLWMQ4xDH6hwvrIRY7yZaBUF6q8F+TqPqrOKUqE84J2rxFGB4dPQ9EQxgbNgqVstXd4/hyccjxeW501xq7bS+JlCe8qwfLLrmxOFrjJ6/akpEsQhxdzqa+Cwg0rmh9E6Qlowf+SNGesyVeke0ZHLyz314HD2aoXCSqookHZ74V9hztpX8yoL+YgVXTrkLuls4f/efLqvzONDOj/3CyfpV83XFOejKhF1EMbS15aBeqgdkG7f2Aohx6ph52xMzc1s6jBD52JS/jcONNoHJAh1ixRqMmrVN+ZlAGZuyUwjk2lHCdc3mXHDe1HtAlEeC/I/gaQjngGA8kimRCBag==',
    ],

    'security' => [
        'authnRequestsSigned' => false,   // kalau true → wajib SigAlg
        'wantAssertionsSigned' => false,
        'wantMessagesSigned' => false,
        'signatureAlgorithm' => 'http://www.w3.org/2001/04/xmldsig-more#rsa-sha256',
        'digestAlgorithm' => 'http://www.w3.org/2001/04/xmlenc#sha256',
    ],
];



