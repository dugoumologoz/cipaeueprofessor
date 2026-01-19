<?php

class SiteConfig {
    private static function getFilePath() {
        return __DIR__ . "/../storage/site_config.json";
    }

    public static function get() {
        $arquivo = self::getFilePath();
        if (!file_exists($arquivo)) {
            return [
                "site_disabled" => false,
                "disabled_message" => "Sistema temporariamente desabilitado para manutenção."
            ];
        }
        $conteudo = file_get_contents($arquivo);
        $dados = json_decode($conteudo, true);
        if (!is_array($dados)) {
            return [
                "site_disabled" => false,
                "disabled_message" => "Sistema temporariamente desabilitado para manutenção."
            ];
        }
        $dados["site_disabled"] = isset($dados["site_disabled"]) ? (bool) $dados["site_disabled"] : false;
        $dados["disabled_message"] = $dados["disabled_message"] ?? "Sistema temporariamente desabilitado para manutenção.";
        return $dados;
    }

    public static function set($dados) {
        $arquivo = self::getFilePath();
        $dir = dirname($arquivo);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        $payload = json_encode($dados, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        return file_put_contents($arquivo, $payload) !== false;
    }
}
