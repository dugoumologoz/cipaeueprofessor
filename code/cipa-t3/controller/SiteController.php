<?php
require_once __DIR__ . "/../utils/SiteConfig.php";

class SiteController {
    public function atualizarStatus($requisicao) {
        if ($requisicao === "POST") {
            $siteDisabled = isset($_POST["site_disabled"]) ? true : false;
            $mensagem = trim($_POST["disabled_message"] ?? "");
            if ($mensagem === "") {
                $mensagem = "Sistema temporariamente desabilitado para manutenção.";
            }
            SiteConfig::set([
                "site_disabled" => $siteDisabled,
                "disabled_message" => $mensagem
            ]);
            $_SESSION["sucesso"] = $siteDisabled ? "Sistema desabilitado com sucesso." : "Sistema habilitado com sucesso.";
            header("Location: /code/cipa-t3/admin/dashboard");
            exit;
        }
    }
}
