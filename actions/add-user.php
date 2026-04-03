<?php
session_start();

    require ("../config/connection.php");
    
    if (isset($_POST['add-user'])) {
        if ($_POST['password'] != $_POST['cpassword']) {
            echo "As senhas estão diferentes";
            exit;
    } else {

        $name = mysqli_real_escape_string($conn, trim($_POST['name']));
        $email = mysqli_real_escape_string($conn, trim($_POST['email']));
        $birthdate = mysqli_real_escape_string($conn, trim($_POST['birthdate']));
        $phone_number = mysqli_real_escape_string($conn, trim($_POST['phone_number']));
        $password = isset($_POST['password']) ? mysqli_real_escape_string($conn, trim($_POST['password'])) : '';
        
        
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
            $photo_name = $_FILES['photo']['name'];                     // Nome original do arquivo
            $photo_tmp  = $_FILES['photo']['tmp_name'];                 // Local temporário
            $photo_size = $_FILES['photo']['size'];                     // Tamanho do arquivo
            
            $upload_dir = '../uploads/';                                // Caminho relativo à pasta do script
            $photo_path = $upload_dir . basename($photo_name);          //$photo_path se torna o caminho da imagem
            
            // Verifica formato do arquivo
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
            if (!in_array($_FILES['photo']['type'], $allowed_types)) {
                echo "Formato de imagem não permitido!";
                exit;
            }

            // Verifica tamanho do arquivo
            if ($photo_size > 2 * 1024 * 1024) { // 2MB
                echo "Arquivo muito grande!";
                exit;
            }

            // Move o arquivo --> caso use linux, tenha certeza que o diretorio tem as permissões necessarias!
            if (move_uploaded_file($photo_tmp, $photo_path)) {
                echo "Upload realizado com sucesso!";
            } else {
                echo "Erro ao mover arquivo.";
            }
            
            // Faz inserção no banco de dados com o caminho do arquivo, na pasta uploads
            $sql = "insert into users (name, email, birthdate, phone_number, password, photo) values ('$name', '$email', '$birthdate', '$phone_number', '$password', '$photo_path');";
            if (mysqli_query($conn, $sql)) {
                //echo "Usuário cadastrado com sucesso! Imagem carregada";
                header("Location: ../index.php");
                exit;
            } else {
                echo "Erro no SQL: " . mysqli_error($conn);
            }

        } else {
            // faz inserção no banco sem o arquivo photo
            $sql = "insert into users (name, email, birthdate, phone_number, password) values ('$name', '$email', '$birthdate', '$phone_number', '$password');";
            if (mysqli_query($conn, $sql)) {
                //echo "Usuário cadastrado com sucesso!, Imagem não carregada";
                header("Location: ../index.php");
                exit;
            } else {
                echo "Erro no SQL: " . mysqli_error($conn);
            }
        }
    }
}

?>