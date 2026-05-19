/* eslint-env module */

import { attr, hasClass, toggleClass } from '../ext/src/dom.js';
import { isset } from './dom.js';
import { aemi } from './environment.js';

export const isToggled = function isToggled( element ) {
    return hasClass( element, 'toggled' );
};

export const doToggle = function doToggle( element ) {
    return toggleClass( element, 'toggled' );
};

export const isOnFirstHeader = function isOnFirstHeader( element, environment = aemi ) {
    const { bottom } = environment.get( 'first-header' ).getClientRects()[0];
    const { top } = element.getClientRects()[0];
    return bottom > top;
};

export const isWrapperToggled = function isWrapperToggled( environment = aemi ) {
    return environment.assert( 'nav-toggle' ) && isToggled( environment.get( 'nav-toggle' ) ) ||
        environment.assert( 'sea-toggle' ) && isToggled( environment.get( 'sea-toggle' ) );
};

export const addNoOpener = function addNoOpener( link ) {
    if ( link instanceof HTMLAnchorElement ) {
        const relAttr = attr( link, 'rel' ) || '';
        if ( !relAttr.includes( 'noopener' ) ) {
            attr( link, 'rel', isset( relAttr ) ? `${ relAttr } noopener` : 'noopener' );
        }
    }
};

const FOCUSABLE_SELECTOR = [
    'a[href]',
    'area[href]',
    'input:not([disabled]):not([type="hidden"])',
    'select:not([disabled])',
    'textarea:not([disabled])',
    'button:not([disabled])',
    'iframe',
    '[tabindex]:not([tabindex="-1"])',
    '[contenteditable="true"]'
].join( ',' );

export const getFocusable = function getFocusable( container ) {
    if ( !container ) {
        return [];
    }
    return Array.from( container.querySelectorAll( FOCUSABLE_SELECTOR ) )
        .filter( el => !el.hasAttribute( 'inert' ) && el.offsetParent !== null );
};

export const trapFocus = function trapFocus( event, container ) {
    if ( event.key !== 'Tab' ) {
        return;
    }
    const focusable = getFocusable( container );
    if ( focusable.length === 0 ) {
        event.preventDefault();
        return;
    }
    const first = focusable[0];
    const last = focusable[focusable.length - 1];
    const active = document.activeElement;
    if ( event.shiftKey ) {
        if ( active === first || !container.contains( active ) ) {
            event.preventDefault();
            last.focus();
        }
    }
    else if ( active === last || !container.contains( active ) ) {
        event.preventDefault();
        first.focus();
    }
};

export const announce = function announce( message ) {
    const region = document.getElementById( 'aemi-status' );
    if ( region && typeof message === 'string' ) {
        region.textContent = '';
        // Force AT re-announce by writing on next frame.
        window.requestAnimationFrame( () => {
            region.textContent = message;
        } );
    }
};

export default {
    isOnFirstHeader,
    isWrapperToggled,
    isToggled,
    doToggle,
    addNoOpener,
    getFocusable,
    trapFocus,
    announce
};
