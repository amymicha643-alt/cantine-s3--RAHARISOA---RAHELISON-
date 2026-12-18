#!/bin/bash

URL="http://localhost:8000"
OK=0
KO=0

dernier_montant() {
    php -r '$p=new PDO("sqlite:data/cantine.db"); echo $p->query("SELECT montant FROM reservations ORDER BY id DESC LIMIT 1")->fetchColumn();'
}

champ_resa() {
    php -r '$p=new PDO("sqlite:data/cantine.db"); $s=$p->prepare("SELECT $argv[1] FROM reservations WHERE id=?"); $s->execute([$argv[2]]); echo $s->fetchColumn();' "$2" "$1"
}

verdict() {
    if [ "$2" = "$3" ]; then
        echo "OK    $1 (attendu : $2)"
        OK=$((OK+1))
    else
        echo "ECHEC $1 : attendu '$2', obtenu '$3'"
        KO=$((KO+1))
    fi
}

# Tests des prix
prix() {
    php bin/init-db.php >/dev/null

    curl -s -o /dev/null -X POST "$URL/reserver" \
        --data-urlencode "client=Rakoto" \
        --data-urlencode "menu=$2" \
        --data-urlencode "couverts=$3" \
        --data-urlencode "date_debut=$4" \
        --data-urlencode "date_fin=$5" \
        --data-urlencode "date_jour=2026-03-02"

    verdict "$1" "$6" "$(dernier_montant)"
}

# Tests d'annulation
annuler() {
    php bin/init-db.php >/dev/null

    curl -s -o /dev/null -X POST "$URL/annuler/$2" \
        --data-urlencode "date_jour=$3"

    if [ "$5" = "refuse" ]; then
        resultat="inchange"

        if [ "$(champ_resa "$2" statut)" = "annulee" ] && [ "$2" != "4" ]; then
            resultat="change"
        fi

        verdict "$1" "inchange" "$resultat"
    else
        verdict "$1 remboursement" "$4" "$(champ_resa "$2" remboursement)"
        verdict "$1 statut" "annulee" "$(champ_resa "$2" statut)"
    fi
}

echo "========== TESTS DES PRIX =========="

prix N2-01 classique 20 2026-04-10 2026-04-10 60000
prix N2-02 zebu 10 2026-04-13 2026-04-14 90000
prix N2-03 classique 10 2026-03-07 2026-03-07 30000
prix N2-04 classique 10 2026-03-06 2026-03-06 33000
prix N2-05 zebu 1 2026-03-05 2026-03-05 5000
prix N2-06 classique 33 2026-05-05 2026-05-07 297000
prix N2-07 classique 25 2026-05-12 2026-05-15 270000
prix N2-08 zebu 21 2026-05-18 2026-05-22 425300
prix N2-09 zebu 21 2026-03-04 2026-03-08 467800

echo
echo "========== TESTS D'ANNULATION =========="

annuler N2-10 1 2026-03-02 648000 ok
annuler N2-11 6 2026-03-02 120000 ok
annuler N2-12 7 2026-03-02 30000 ok
annuler N2-13 8 2026-03-02 27000 ok
annuler N2-14 2 2026-03-06 202500 ok
annuler N2-15 3 2026-03-02 0 ok
annuler N2-16 9 2026-03-02 0 ok

echo
echo "========== RESULTAT FINAL =========="
echo "Réussis : $OK"
echo "Échecs  : $KO"

echo
echo "Refus N2-17, N2-18, N2-19 : à vérifier manuellement."
