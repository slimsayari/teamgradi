$(function (){
    if($('#Acheteur_qualite option:selected').text() == 'Brokers') {
        $('#brocker_acheteur').show();
    } else {
        $('#brocker_acheteur').hide();
    }

    $(function () {
        $('[data-toggle="tooltip"]').tooltip({
            html: true
        });
    });

    $('#Acheteur_qualite').on('change', function(){
        if($('#Acheteur_qualite option:selected').text() == 'Brokers') {
            $('#brocker_acheteur').show();
        } else {
            $('#brocker_acheteur').hide();
        }
    });

    $( "a#dropdownMenuLink" ).click(function() {
        $( "header.header-top .dropdown-menu" ).slideToggle();
    });
    $( ".resp" ).click(function() {
        $( ".menu_2" ).slideToggle();
    });

    $('#send_pdf').on('click', function(){
        // Récupérer les valeurs des champs texte avec la classe "spectateur"
        var valeurs = [];
        var id = $(this).data('commande-id');

        // Envoyer les valeurs à l'action PHP via AJAX
        $.ajax({
            url: Routing.generate('send_pdf_email_commande', {id: id}),
            type: 'POST',
            data: {
                destinataire: $('#destinataire').val(),
                en_copie: $('#en_copie').val(),
                langue: $('#langue').val(),
                texte_supp: $('#texte_supp').val()
            },
            success: function(response) {
                alert('Le pdf à été envoyé.');
            },
            error: function(xhr, status, error) {
                // Gérer les erreurs éventuelles
                console.error(error);
            }
        });

    });

    $('#valider-spectateur').on('click', function(){
        // Récupérer les valeurs des champs texte avec la classe "spectateur"
        var valeurs = [];
        var ids = [];
        var id = $(this).data('commande-id');
        $('input[type="text"].spectateur_list').each(function() {
            valeurs.push($(this).val());
            ids.push($(this).data('spectateur-id'));
        });

        // Envoyer les valeurs à l'action PHP via AJAX
        $.ajax({
            url: Routing.generate('valider_spectateur_commande', {id: id}),
            type: 'POST',
            data: {
                valeurs: valeurs,
                ids: ids
            },
            success: function(response) {
                alert('Liste des spectateurs à été modifier.');
                location.reload();
            },
            error: function(xhr, status, error) {
                // Gérer les erreurs éventuelles
                console.error(error);
            }
        });

    });

    $(document).on('click', '.delete-spectateur', function() {
        var ligne = $(this).closest('tr');
        var id = ligne.data('id');

        if (confirm("Êtes-vous sûr de vouloir supprimer cette ligne ?")) {
            $.ajax({
                url: Routing.generate('supprimer_spectateur_commande', {id: id}),
                type: 'POST',
                data: { id: id },
                success: function(response) {
                    // Supprimer la ligne du tableau
                    ligne.remove();
                    alert("Ligne supprimée avec succès.");
                },
                error: function(xhr, status, error) {
                    // Gérer les erreurs éventuelles
                    console.error(error);
                }
            });
        }
    });

    $(document).on('click', '#delete-history-spectateur', function() {
        var id = $(this).data('commande-id');
        var table = $(this).closest('table');

        if (confirm("Êtes-vous sûr de vouloir supprimer l'historique ?")) {
            $.ajax({
                url: Routing.generate('supprimer_historique_spectateur_commande', {id: id}),
                type: 'POST',
                data: { id: id },
                success: function(response) {
                    // Supprimer la ligne du tableau
                    table.find('tbody tr').remove();
                    alert("historique supprimée avec succès.");
                },
                error: function(xhr, status, error) {
                    // Gérer les erreurs éventuelles
                    console.error(error);
                }
            });
        }
    });

    $(document).on('click', '#desactiver-commande', function() {
        var id = $(this).data('commande-id');

        if (confirm("Êtes-vous sûr de vouloir désactiver la commande ?")) {
            $.ajax({
                url: Routing.generate('desactiver_commande', {id: id}),
                type: 'POST',
                data: { id: id },
                success: function(response) {
                    // Supprimer la ligne du tableau
                    alert("Commande désactiver avec succès.");
                    location.reload();
                },
                error: function(xhr, status, error) {
                    // Gérer les erreurs éventuelles
                    console.error(error);
                }
            });
        }
    });

    $(document).on('click', '#activer-commande', function() {
        var id = $(this).data('commande-id');

        if (confirm("Êtes-vous sûr de vouloir activer la commande ?")) {
            $.ajax({
                url: Routing.generate('activer_commande', {id: id}),
                type: 'POST',
                data: { id: id },
                success: function(response) {
                    // Supprimer la ligne du tableau
                    alert("Commande activer avec succès.");
                    location.reload();
                },
                error: function(xhr, status, error) {
                    // Gérer les erreurs éventuelles
                    console.error(error);
                }
            });
        }
    });

});

$(document).ready(function() {
    $('.field-collection-item .session').each(function (i, e) {
        var selectElement = $(this); // le select actuel

        // Si le select actuel n'a pas d'options
        if (selectElement.find('option').length === 0) {
            // Ajoute la classe 'serieToHide' à l'élément parent '.field-collection-item'
            selectElement.closest('.field-collection-item').addClass('serieToHide');
        }
    });

    $('.field-collection-item .eventtohide').each(function (i, e) {
        var selectElement = $(this); // le select actuel
        selectElement.closest('.form-group').hide();
        if($(this).val() != $('#current_event').val()) {
            // Si le select actuel n'a pas d'options
            selectElement.closest('.field-collection-item').addClass('serieToHide');
        }
    });
    
    $('.select2').select2();

    $('.field-collection-add-button').on('click', function (e){
        setTimeout(function (){
            $('.select2').select2();
            $('.field-collection-item .eventtohide').each(function (i, e) {
                if($(this).val() == '') {
                    $(this).val($('#current_event').val());
                }
            });
        }, 500);
    });

    document.querySelectorAll('.editor').forEach(editorElement => {
        ClassicEditor
            .create(editorElement)
            .catch(error => {
                console.error(error);
            });
    });

});