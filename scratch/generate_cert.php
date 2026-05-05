<?php
$dn = array(
    "countryName" => "PE",
    "stateOrProvinceName" => "Lima",
    "localityName" => "Lima",
    "organizationName" => "WCOSCOL",
    "organizationalUnitName" => "Dev",
    "commonName" => "FactuRixDemo",
    "emailAddress" => "soporte@wcoscol.com"
);

$config = array('config' => 'C:/www/php8/extras/ssl/openssl.cnf');

// Generate a new private (and public) key pair
$privkey = openssl_pkey_new(array(
    "private_key_bits" => 2048,
    "private_key_type" => OPENSSL_KEYTYPE_RSA,
    "config" => $config['config']
));

// Generate a certificate signing request
$csr = openssl_csr_new($dn, $privkey, $config);

// Generate a self-signed cert, valid for 365 days
$x509 = openssl_csr_sign($csr, null, $privkey, $days=365, $config);

// Export to file
if (!openssl_x509_export($x509, $certout)) {
    die("Error exporting certificate: " . openssl_error_string());
}
if (!openssl_pkey_export($privkey, $pkeyout, null, $config)) {
    die("Error exporting private key: " . openssl_error_string());
}

file_put_contents(__DIR__ . '/../cert/cert.pem', $certout);
file_put_contents(__DIR__ . '/../cert/key.pem', $pkeyout);
file_put_contents(__DIR__ . '/../cert/full.pem', $pkeyout . "\n" . $certout);

// Export to PFX
openssl_pkcs12_export($x509, $pfxout, $privkey, "12345678");
file_put_contents(__DIR__ . '/../cert/demo.pfx', $pfxout);

echo "Certificates generated successfully using PHP OpenSSL extension!\n";
