BX.namespace('Miroslav.Test.Tasks');

BX.Miroslav.Test.Tasks = {
    ufield: null,
    init: function (uf) {
        this.ufield = uf
        BX.addCustomEvent('OnEditorCreated', BX.delegate(this.disViol, this));
    },
    disViol: function(event, data) {
        $('input[name="ACTION[0][ARGUMENTS][data]['+this.ufield+']').eq(1).prop('disabled', true);
    }
}