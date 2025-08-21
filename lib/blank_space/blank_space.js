(function() {
    tinymce.PluginManager.add('br', function(editor, url) {
        // Agregar una acción para el botón
        editor.addButton('br', {
            text: '[ BR ]', // Texto que aparecerá en el botón
            onclick: function() {
                // Insertar un espacio en blanco en el editor
                editor.insertContent('<br class="br-custom">');
      
            }
        });
    });
})();