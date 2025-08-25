BX.namespace('Miroslav.Test.Crm.Deals');

BX.Miroslav.Test.Crm.Deals = {
    init: function () {
        BX.addCustomEvent('BX.Crm.EntityEditorSection:onLayout', BX.delegate(this.hideButtons, this));
    },
    hideButtons: function(event, data) {
        if(event._id == 'main')	{
            $('.crm-entity-widget-client-actions-container').first().hide()
        
        }
    }
}