@extends('layouts.main')

@section('title','Adicionar novo contato')

@section('content')

<h1 class="index-title m-0">Adicionar novo contato:</h1>

<form id="contact-form">
    <div class="form-group">
        <label for="title">Nome: </label>
        <input type="text" class="form-control" id="name" name="name" placeholder="Nome do contato" required>
    </div>

    <div class="form-group">
        <label for="title">E-mail: </label>
        <input type="text" class="form-control" id="email" name="email" placeholder="Ex: exemplo@exemplo.com" required>
    </div>

    <div class="form-group">
        <label for="title">Telefone: </label>
        <input type="text" class="form-control" id="phone" name="phone" placeholder="Ex: (99) 9 9999-9999">
    </div>

    <div class="form-group">
        <label for="title">Observação: </label>
        <textarea name="observation" id="observation" class="form-control" placeholder="Observação do contato"></textarea>
    </div>

    <input type="submit" class="btn-envia btn btn-primary" value="Criar contato">
    <a href="/" class="btn-envia btn btn-danger">
        Cancelar
    </a>
</form>

@endsection

<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('contact-form');

    form.addEventListener('submit', function(e) {
        e.preventDefault();

        const data = {
            name: document.getElementById('name').value,
            email: document.getElementById('email').value,
            phone: document.getElementById('phone').value,
            observation: document.getElementById('observation').value
        };

        axios.post('/api/contacts', data)
            .then(response => {
                alert('Contato criado com sucesso!');

                window.location.href = '/';
            })
            .catch(error => {

                if (error.response && error.response.status === 422) {
                    const errors = error.response.data.errors;

                    let mensagem = '';

                    for (let campo in errors) {
                        mensagem += errors[campo][0] + '\n';
                    }

                    alert(mensagem);
                } else {
                    alert('Erro ao cadastrar contato');
                }

                console.error(error);
            });
    });

});
</script>