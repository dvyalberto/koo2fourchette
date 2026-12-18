<?php

if (isset($_GET['page']) && $_GET['page'] == 'recette') {

    if (isset($_GET['id'])) {

        require_once __DIR__ . '/app/controller/detail-recette.controller.php';

    } else {

        require_once __DIR__ . '/app/controller/recette.controller.php';

    }
}

require_once __DIR__ . '/app/view/common/header.php';

if (isset($_GET['page']) && $_GET['page'] == 'recette') {

    if (isset($_GET['id'])) {

        require_once __DIR__ . '/app/view/common/detail-recette.php';

    } else {

        require_once __DIR__ . '/app/view/recette.php';

    }

} elseif (isset($_GET['page']) && $_GET['page'] == 'conexxion') {

    require_once __DIR__ . '/app/view/conexxion.php';

} else {

    require_once __DIR__ . '/app/view/accueil.php';

}

require_once __DIR__ . '/app/view/common/footer.php';