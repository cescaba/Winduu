/* global winduuMegamenu, wp */

// ---------------------------------------------------------------------------
// Tabs
// ---------------------------------------------------------------------------

document.querySelectorAll( '.mm-tab-btn' ).forEach( function ( btn ) {
	btn.addEventListener( 'click', function () {
		document.querySelectorAll( '.mm-tab-btn' ).forEach( function ( b ) { b.classList.remove( 'active' ); } );
		document.querySelectorAll( '.mm-tab' ).forEach( function ( t ) { t.classList.remove( 'active' ); } );
		btn.classList.add( 'active' );
		document.getElementById( 'tab-' + btn.dataset.tab ).classList.add( 'active' );
	} );
} );

// ---------------------------------------------------------------------------
// Helpers: build HTML for dynamic elements
// ---------------------------------------------------------------------------

function buildPageSelect( name, selectedId ) {
	selectedId = selectedId || '';
	var html = '<select name="' + name + '"><option value="">— Seleccionar página —</option>';
	( winduuMegamenu.pages || [] ).forEach( function ( page ) {
		var sel = String( page.id ) === String( selectedId ) ? ' selected' : '';
		html += '<option value="' + page.id + '"' + sel + '>' + page.title + '</option>';
	} );
	html += '</select>';
	return html;
}

function buildImagePicker( name ) {
	return '<div class="mm-img-field">'
		+ '<input type="hidden" name="' + name + '" value="" class="mm-img-id">'
		+ '<img src="" class="mm-img-preview" style="max-width:80px;display:none;margin-bottom:4px;">'
		+ '<button type="button" class="button mm-img-upload">Seleccionar</button>'
		+ '<button type="button" class="button mm-img-remove" style="display:none">Quitar</button>'
		+ '</div>';
}

function buildGroupHTML( sectionKey, gi ) {
	var prefix = 'winduu_megamenu_' + sectionKey + '[groups][' + gi + ']';
	return '<div class="mm-group" data-group-index="' + gi + '">'
		+ '<div class="mm-group-header">'
		+   '<strong>Grupo ' + ( gi + 1 ) + '</strong>'
		+   '<button type="button" class="button mm-remove-group">Eliminar grupo</button>'
		+ '</div>'
		+ '<div class="mm-row">'
		+   '<div class="mm-field"><label>Página del grupo</label>' + buildPageSelect( prefix + '[page_id]' ) + '</div>'
		+   '<div class="mm-field"><label>Label visible</label><input type="text" name="' + prefix + '[label]" value=""></div>'
		+ '</div>'
		+ '<div class="mm-row">'
		+   '<div class="mm-field"><label>Detail title (hover)</label><input type="text" name="' + prefix + '[detail_title]" value=""></div>'
		+   '<div class="mm-field"><label>Descripción (hover)</label><textarea name="' + prefix + '[product_description]"></textarea></div>'
		+ '</div>'
		+ '<div class="mm-products">'
		+   '<strong style="font-size:12px;text-transform:uppercase;color:#666;display:block;margin-bottom:8px;">Productos</strong>'
		+   '<div class="mm-products-list"></div>'
		+   '<button type="button" class="button mm-add-btn mm-add-product" data-section="' + sectionKey + '" data-group="' + gi + '">+ Añadir producto</button>'
		+ '</div>'
		+ '</div>';
}

function buildProductHTML( sectionKey, gi, pi ) {
	var prefix = 'winduu_megamenu_' + sectionKey + '[groups][' + gi + '][products][' + pi + ']';
	return '<div class="mm-product">'
		+ '<div class="mm-field"><label>Página</label>' + buildPageSelect( prefix + '[page_id]' ) + '</div>'
		+ '<div class="mm-field"><label>Label</label><input type="text" name="' + prefix + '[label]" value=""></div>'
		+ '<div class="mm-field mm-field--detail"><label>Detail title (hover)</label><input type="text" name="' + prefix + '[detail_title]" value=""></div>'
		+ '<div class="mm-field mm-field--desc"><label>Descripción (hover)</label><textarea name="' + prefix + '[product_description]"></textarea></div>'
		+ '<div class="mm-field"><label>Imagen (móvil)</label>' + buildImagePicker( prefix + '[image_id]' ) + '</div>'
		+ '<div class="mm-field mm-field--center"><button type="button" class="button mm-remove-product">×</button></div>'
		+ '</div>';
}

function buildColumnHTML( ci ) {
	var prefix = 'winduu_megamenu_complementos[columns][' + ci + ']';
	return '<div class="mm-column" data-column-index="' + ci + '">'
		+ '<div class="mm-group-header">'
		+   '<strong>Columna ' + ( ci + 1 ) + '</strong>'
		+   '<button type="button" class="button mm-remove-column">Eliminar columna</button>'
		+ '</div>'
		+ '<div class="mm-field" style="margin-bottom:12px;">'
		+   '<label>Título de columna</label>'
		+   '<input type="text" name="' + prefix + '[title]" value="">'
		+ '</div>'
		+ '<div class="mm-items-list"></div>'
		+ '<button type="button" class="button mm-add-btn mm-add-col-item" data-column="' + ci + '">+ Añadir item</button>'
		+ '</div>';
}

function buildColItemHTML( ci, ii ) {
	var prefix = 'winduu_megamenu_complementos[columns][' + ci + '][items][' + ii + ']';
	return '<div class="mm-item">'
		+ '<div class="mm-field"><label>Página</label>' + buildPageSelect( prefix + '[page_id]' ) + '</div>'
		+ '<div class="mm-field"><label>URL libre <span style="font-weight:400;color:#999;">(tiene prioridad)</span></label><input type="text" name="' + prefix + '[custom_url]" value="" placeholder="https://..."></div>'
		+ '<div class="mm-field"><label>Label</label><input type="text" name="' + prefix + '[label]" value=""></div>'
		+ '<div class="mm-field mm-field--center"><button type="button" class="button mm-remove-item">×</button></div>'
		+ '</div>';
}

function buildNosotrosItemHTML( ii ) {
	var prefix = 'winduu_megamenu_nosotros[items][' + ii + ']';
	return '<div class="mm-item">'
		+ '<div class="mm-field"><label>Página</label>' + buildPageSelect( prefix + '[page_id]' ) + '</div>'
		+ '<div class="mm-field"><label>Label</label><input type="text" name="' + prefix + '[label]" value=""></div>'
		+ '<div class="mm-field mm-field--center"><button type="button" class="button mm-remove-nosotros-item">×</button></div>'
		+ '</div>';
}

// ---------------------------------------------------------------------------
// Reindex helpers
// ---------------------------------------------------------------------------

function reindexNames( el, pattern, replacement ) {
	el.querySelectorAll( '[name]' ).forEach( function ( field ) {
		field.name = field.name.replace( pattern, replacement );
	} );
}

function reindexGroups( sectionKey ) {
	var container = document.getElementById( sectionKey + '-groups' );
	if ( ! container ) { return; }
	var groups = container.querySelectorAll( ':scope > .mm-group' );
	groups.forEach( function ( group, gi ) {
		group.dataset.groupIndex = gi;
		group.querySelector( '.mm-group-header strong' ).textContent = 'Grupo ' + ( gi + 1 );
		reindexNames( group, /\[groups\]\[\d+\]/g, '[groups][' + gi + ']' );
		var addBtn = group.querySelector( '.mm-add-product' );
		if ( addBtn ) { addBtn.dataset.group = gi; }
		reindexProducts( group, sectionKey, gi );
	} );
}

function reindexProducts( groupEl, sectionKey, gi ) {
	var products = groupEl.querySelectorAll( '.mm-products-list > .mm-product' );
	products.forEach( function ( product, pi ) {
		reindexNames( product, /\[products\]\[\d+\]/g, '[products][' + pi + ']' );
	} );
}

function reindexColumns() {
	var container = document.getElementById( 'complementos-columns' );
	if ( ! container ) { return; }
	var cols = container.querySelectorAll( ':scope > .mm-column' );
	cols.forEach( function ( col, ci ) {
		col.dataset.columnIndex = ci;
		col.querySelector( '.mm-group-header strong' ).textContent = 'Columna ' + ( ci + 1 );
		reindexNames( col, /\[columns\]\[\d+\]/g, '[columns][' + ci + ']' );
		var addBtn = col.querySelector( '.mm-add-col-item' );
		if ( addBtn ) { addBtn.dataset.column = ci; }
		reindexColumnItems( col, ci );
	} );
}

function reindexColumnItems( colEl, ci ) {
	var items = colEl.querySelectorAll( '.mm-items-list > .mm-item' );
	items.forEach( function ( item, ii ) {
		reindexNames( item, /\[items\]\[\d+\]/g, '[items][' + ii + ']' );
	} );
}

function reindexNosotros() {
	var container = document.getElementById( 'nosotros-items' );
	if ( ! container ) { return; }
	var items = container.querySelectorAll( ':scope > .mm-item' );
	items.forEach( function ( item, ii ) {
		reindexNames( item, /\[items\]\[\d+\]/g, '[items][' + ii + ']' );
	} );
}

// ---------------------------------------------------------------------------
// Footer builders
// ---------------------------------------------------------------------------

function buildFooterItemHTML( ci, gi, ii ) {
	var prefix = 'winduu_megamenu_footer[cols][' + ci + '][groups][' + gi + '][items][' + ii + ']';
	return '<div class="mm-item">'
		+ '<div class="mm-field"><label>Página</label>' + buildPageSelect( prefix + '[page_id]' ) + '</div>'
		+ '<div class="mm-field"><label>URL libre <span style="font-weight:400;color:#999;">(tiene prioridad)</span></label><input type="text" name="' + prefix + '[custom_url]" value="" placeholder="https://..."></div>'
		+ '<div class="mm-field"><label>Label</label><input type="text" name="' + prefix + '[label]" value=""></div>'
		+ '<div class="mm-field mm-field--center"><button type="button" class="button mm-remove-footer-item">×</button></div>'
		+ '</div>';
}

function buildFooterGroupHTML( ci, gi ) {
	var prefix = 'winduu_megamenu_footer[cols][' + ci + '][groups][' + gi + ']';
	return '<div class="mm-group mm-footer-group" data-group-index="' + gi + '">'
		+ '<div class="mm-group-header"><strong>Grupo ' + ( gi + 1 ) + '</strong><button type="button" class="button mm-remove-footer-group">Eliminar grupo</button></div>'
		+ '<div class="mm-field" style="margin-bottom:12px;"><label>Título del grupo</label><input type="text" name="' + prefix + '[title]" value=""></div>'
		+ '<div class="mm-items-list"></div>'
		+ '<button type="button" class="button mm-add-btn mm-add-footer-item" data-col="' + ci + '" data-group="' + gi + '">+ Añadir item</button>'
		+ '</div>';
}

function buildSocialItemHTML( ii ) {
	var prefix = 'winduu_megamenu_footer[social][' + ii + ']';
	return '<div class="mm-item">'
		+ '<div class="mm-field"><label>Nombre</label><input type="text" name="' + prefix + '[label]" value=""></div>'
		+ '<div class="mm-field"><label>URL</label><input type="text" name="' + prefix + '[url]" value="" placeholder="https://..."></div>'
		+ '<div class="mm-field mm-field--center"><button type="button" class="button mm-remove-social-item">×</button></div>'
		+ '</div>';
}

// ---------------------------------------------------------------------------
// Footer reindex helpers
// ---------------------------------------------------------------------------

function reindexFooterGroups( ci ) {
	var container = document.getElementById( 'footer-col-' + ci + '-groups' );
	if ( ! container ) { return; }
	container.querySelectorAll( ':scope > .mm-footer-group' ).forEach( function ( group, gi ) {
		group.dataset.groupIndex = gi;
		group.querySelector( '.mm-group-header strong' ).textContent = 'Grupo ' + ( gi + 1 );
		reindexNames( group, /\[groups\]\[\d+\]/g, '[groups][' + gi + ']' );
		var addBtn = group.querySelector( '.mm-add-footer-item' );
		if ( addBtn ) { addBtn.dataset.group = gi; }
		reindexFooterItems( group, ci, gi );
	} );
}

function reindexFooterItems( groupEl, ci, gi ) {
	groupEl.querySelectorAll( '.mm-items-list > .mm-item' ).forEach( function ( item, ii ) {
		reindexNames( item, /\[items\]\[\d+\]/g, '[items][' + ii + ']' );
	} );
}

function reindexSocial() {
	var container = document.getElementById( 'footer-social' );
	if ( ! container ) { return; }
	container.querySelectorAll( ':scope > .mm-item' ).forEach( function ( item, ii ) {
		reindexNames( item, /\[social\]\[\d+\]/g, '[social][' + ii + ']' );
	} );
}

// ---------------------------------------------------------------------------
// Event delegation — all click handlers
// ---------------------------------------------------------------------------

document.addEventListener( 'click', function ( e ) {
	var t = e.target;

	// -- Add group
	if ( t.matches( '.mm-add-group' ) ) {
		var sectionKey = t.dataset.section;
		var container  = document.getElementById( sectionKey + '-groups' );
		var gi         = container.querySelectorAll( ':scope > .mm-group' ).length;
		container.insertAdjacentHTML( 'beforeend', buildGroupHTML( sectionKey, gi ) );
		return;
	}

	// -- Remove group
	if ( t.matches( '.mm-remove-group' ) ) {
		var group      = t.closest( '.mm-group' );
		var groupsEl   = group.closest( '[id$="-groups"]' );
		var sk         = groupsEl.id.replace( '-groups', '' );
		group.remove();
		reindexGroups( sk );
		return;
	}

	// -- Add product
	if ( t.matches( '.mm-add-product' ) ) {
		var sk2      = t.dataset.section;
		var gi2      = parseInt( t.dataset.group, 10 );
		var group2   = t.closest( '.mm-group' );
		var list     = group2.querySelector( '.mm-products-list' );
		var pi       = list.querySelectorAll( '.mm-product' ).length;
		list.insertAdjacentHTML( 'beforeend', buildProductHTML( sk2, gi2, pi ) );
		return;
	}

	// -- Remove product
	if ( t.matches( '.mm-remove-product' ) ) {
		var product  = t.closest( '.mm-product' );
		var group3   = product.closest( '.mm-group' );
		var groupsEl2 = group3.closest( '[id$="-groups"]' );
		var sk3      = groupsEl2.id.replace( '-groups', '' );
		var gi3      = parseInt( group3.dataset.groupIndex, 10 );
		product.remove();
		reindexProducts( group3, sk3, gi3 );
		return;
	}

	// -- Add column (Complementos)
	if ( t.matches( '.mm-add-column' ) ) {
		var container2 = document.getElementById( 'complementos-columns' );
		var ci         = container2.querySelectorAll( ':scope > .mm-column' ).length;
		container2.insertAdjacentHTML( 'beforeend', buildColumnHTML( ci ) );
		return;
	}

	// -- Remove column
	if ( t.matches( '.mm-remove-column' ) ) {
		t.closest( '.mm-column' ).remove();
		reindexColumns();
		return;
	}

	// -- Add column item
	if ( t.matches( '.mm-add-col-item' ) ) {
		var ci2   = parseInt( t.dataset.column, 10 );
		var col   = t.closest( '.mm-column' );
		var list2 = col.querySelector( '.mm-items-list' );
		var ii    = list2.querySelectorAll( '.mm-item' ).length;
		list2.insertAdjacentHTML( 'beforeend', buildColItemHTML( ci2, ii ) );
		return;
	}

	// -- Remove column item
	if ( t.matches( '.mm-remove-item' ) ) {
		var item  = t.closest( '.mm-item' );
		var col2  = item.closest( '.mm-column' );
		var ci3   = parseInt( col2.dataset.columnIndex, 10 );
		item.remove();
		reindexColumnItems( col2, ci3 );
		return;
	}

	// -- Add nosotros item
	if ( t.matches( '.mm-add-nosotros-item' ) ) {
		var container3 = document.getElementById( 'nosotros-items' );
		var ii2        = container3.querySelectorAll( ':scope > .mm-item' ).length;
		container3.insertAdjacentHTML( 'beforeend', buildNosotrosItemHTML( ii2 ) );
		return;
	}

	// -- Remove nosotros item
	if ( t.matches( '.mm-remove-nosotros-item' ) ) {
		t.closest( '.mm-item' ).remove();
		reindexNosotros();
		return;
	}

	// -- Add footer group
	if ( t.matches( '.mm-add-footer-group' ) ) {
		var ci      = parseInt( t.dataset.col, 10 );
		var container = document.getElementById( 'footer-col-' + ci + '-groups' );
		var gi      = container.querySelectorAll( ':scope > .mm-footer-group' ).length;
		container.insertAdjacentHTML( 'beforeend', buildFooterGroupHTML( ci, gi ) );
		return;
	}

	// -- Remove footer group
	if ( t.matches( '.mm-remove-footer-group' ) ) {
		var group     = t.closest( '.mm-footer-group' );
		var container = group.closest( '[id$="-groups"]' );
		var ci        = parseInt( container.id.replace( 'footer-col-', '' ).replace( '-groups', '' ), 10 );
		group.remove();
		reindexFooterGroups( ci );
		return;
	}

	// -- Add footer item
	if ( t.matches( '.mm-add-footer-item' ) ) {
		var ci    = parseInt( t.dataset.col, 10 );
		var gi    = parseInt( t.dataset.group, 10 );
		var group = t.closest( '.mm-footer-group' );
		var list  = group.querySelector( '.mm-items-list' );
		var ii    = list.querySelectorAll( '.mm-item' ).length;
		list.insertAdjacentHTML( 'beforeend', buildFooterItemHTML( ci, gi, ii ) );
		return;
	}

	// -- Remove footer item
	if ( t.matches( '.mm-remove-footer-item' ) ) {
		var item  = t.closest( '.mm-item' );
		var group = item.closest( '.mm-footer-group' );
		var cont  = group.closest( '[id$="-groups"]' );
		var ci    = parseInt( cont.id.replace( 'footer-col-', '' ).replace( '-groups', '' ), 10 );
		var gi    = parseInt( group.dataset.groupIndex, 10 );
		item.remove();
		reindexFooterItems( group, ci, gi );
		return;
	}

	// -- Add social item
	if ( t.matches( '.mm-add-social-item' ) ) {
		var container = document.getElementById( 'footer-social' );
		var ii        = container.querySelectorAll( ':scope > .mm-item' ).length;
		container.insertAdjacentHTML( 'beforeend', buildSocialItemHTML( ii ) );
		return;
	}

	// -- Remove social item
	if ( t.matches( '.mm-remove-social-item' ) ) {
		t.closest( '.mm-item' ).remove();
		reindexSocial();
		return;
	}

	// -- Media uploader: select image
	if ( t.matches( '.mm-img-upload' ) ) {
		e.preventDefault();
		var wrapper = t.closest( '.mm-img-field' );
		var frame   = wp.media( {
			title:    'Seleccionar imagen',
			button:   { text: 'Usar esta imagen' },
			multiple: false,
		} );
		frame.on( 'select', function () {
			var att     = frame.state().get( 'selection' ).first().toJSON();
			var thumbUrl = ( att.sizes && att.sizes.thumbnail ) ? att.sizes.thumbnail.url : att.url;
			wrapper.querySelector( '.mm-img-id' ).value      = att.id;
			var preview = wrapper.querySelector( '.mm-img-preview' );
			preview.src          = thumbUrl;
			preview.style.display = 'block';
			wrapper.querySelector( '.mm-img-remove' ).style.display = '';
		} );
		frame.open();
		return;
	}

	// -- Media uploader: remove image
	if ( t.matches( '.mm-img-remove' ) ) {
		e.preventDefault();
		var wrapper2  = t.closest( '.mm-img-field' );
		wrapper2.querySelector( '.mm-img-id' ).value           = '';
		var preview2  = wrapper2.querySelector( '.mm-img-preview' );
		preview2.src           = '';
		preview2.style.display = 'none';
		t.style.display        = 'none';
		return;
	}
} );
