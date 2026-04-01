@extends('layouts.main')

@section('title', 'Editando contato: Id ' . $contact->id)

@section('content')

<form id="edit-form">
    
    <div class="form-group">
        <label for="title">Nome: </label>
        <input type="text" class="form-control" id="name" name="name" placeholder="Nome do contato" value="{{$contact->name}}" required>
    </div>

    <div class="form-group">
        <label for="title">E-mail: </label>
        <input type="text" class="form-control" id="email" name="email" placeholder="Ex: exemplo@exemplo.com" value="{{$contact->email}}" required>
    </div>

    <div class="form-group">
        <label for="title">Telefone: </label>
        <input type="text" class="form-control" id="phone" name="phone" placeholder="Ex: (99) 9 9999-9999" value="{{$contact->phone}}">
    </div>

    <div class="form-group">
        <label for="title">Observação: </label>
        <textarea name="observation" id="observation" class="form-control" placeholder="Observação do contato">{{$contact->observation}}</textarea>
    </div>

    <input type="submit" class="btn-envia btn btn-primary" value="Salvar alterações">
    <a href="/" class="btn-envia btn btn-danger">
        Cancelar
    </a>
</form>
@endsection

<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('edit-form');

    form.addEventListener('submit', function(e) {
        e.preventDefault();

        const id = {{ $contact->id }};

        const data = {
            name: document.getElementById('name').value,
            email: document.getElementById('email').value,
            phone: document.getElementById('phone').value,
            observation: document.getElementById('observation').value
        };

        axios.put(`/api/contacts/${id}`, data)
            .then(response => {
                alert('Contato atualizado com sucesso!');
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
                    alert('Erro ao atualizar contato');
                }

                console.error(error);
            });
    });

});
</script>