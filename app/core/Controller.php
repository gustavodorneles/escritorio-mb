<?php

namespace App\Core;

/**
 * Classe base para todos os Controllers
 */
abstract class Controller
{
    /**
     * Renderiza uma view com layout
     *
     * @param string $viewName Nome da view (ex: 'clientes/listar')
     * @param array $data Dados a serem passados para a view
     */
    protected function view($viewName, $data = [])
    {
        $viewPath = "../app/views/{$viewName}.php";

        if (!file_exists($viewPath)) {
            die("Erro: View '{$viewName}' não encontrada.");
        }

        // Extrai os dados para variáveis locais
        extract($data);

        // Inclui o layout com header, conteúdo e footer
        require_once "../app/views/layouts/header.php";
        require_once $viewPath;
        require_once "../app/views/layouts/footer.php";
    }

    /**
     * Renderiza apenas uma view sem layout (útil para AJAX ou componentes)
     *
     * @param string $viewName
     * @param array $data
     */
    protected function partialView($viewName, $data = [])
    {
        $viewPath = "../app/views/{$viewName}.php";
        if (file_exists($viewPath)) {
            extract($data);
            require_once $viewPath;
        }
    }

    /**
     * Redireciona para uma URL amigável
     *
     * @param string $url Ex: 'clientes', 'processos/editar/1'
     */
    protected function redirect($url)
    {
        header("Location: /{$url}");
        exit;
    }

    /**
     * Verifica se o usuário está logado
     *
     * @return bool
     */
    protected function isLoggedIn()
    {
        return isset($_SESSION['usuario_id']);
    }

    /**
     * Verifica se o usuário tem nível de acesso específico
     *
     * @param array $roles Ex: ['ADMIN', 'ADVOGADO']
     * @return bool
     */
    protected function hasRole($roles)
    {
        if (!$this->isLoggedIn()) return false;
        $userRole = $_SESSION['nivel_acesso'] ?? null;
        return in_array($userRole, $roles);
    }

    /**
     * Força autenticação
     */
    protected function requireAuth()
    {
        if (!$this->isLoggedIn()) {
            $_SESSION['msg_erro'] = "Você precisa estar logado.";
            $this->redirect('login');
        }
    }

    /**
     * Força um nível de acesso
     *
     * @param array $roles
     */
    protected function requireRole($roles)
    {
        $this->requireAuth();
        if (!$this->hasRole($roles)) {
            $_SESSION['msg_erro'] = "Acesso negado. Permissão insuficiente.";
            $this->redirect('home');
        }
    }

    /**
     * Adiciona mensagem flash temporária
     *
     * @param string $type success, error, warning, info
     * @param string $message
     */
    protected function addFlashMessage($type, $message)
    {
        $_SESSION["flash_{$type}"] = $message;
    }

    /**
     * Limpa e retorna mensagens flash
     *
     * @return array
     */
    protected function getFlashMessages()
    {
        $messages = [];
        foreach (['success', 'error', 'warning', 'info'] as $type) {
            if (isset($_SESSION["flash_{$type}"])) {
                $messages[$type] = $_SESSION["flash_{$type}"];
                unset($_SESSION["flash_{$type}"]);
            }
        }
        return $messages;
    }

    /**
     * Método opcional chamado antes de qualquer ação
     * Pode ser sobrescrito nos controllers filhos
     */
    public function beforeAction()
    {
        // Pode ser usado para inicializar algo em todos os métodos
    }

    /**
     * Executa o método comum antes da ação e chama o método solicitado
     *
     * @param string $method
     * @param array $params
     */
    public function callAction($method, $params = [])
    {
        $this->beforeAction();

        if (method_exists($this, $method)) {
            call_user_func_array([$this, $method], $params);
        } else {
            http_response_code(404);
            $this->view('error/404');
        }
    }
}