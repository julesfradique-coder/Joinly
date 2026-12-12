<?php
function lire_mot_de_passe($valeur) {
	return is_string($valeur) ? trim($valeur) : "";
}

function mot_de_passe_compatible_bcrypt($mot_de_passe) {
	// Bcrypt tronque après 72 octets et refuse les octets nuls.
	return strlen($mot_de_passe) <= 72 && strpos($mot_de_passe, "\0") === false;
}
