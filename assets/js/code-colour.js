
( function () {
	var KEYWORDS = new Set( (
		'var let const function return if else for while do switch case break continue new ' +
		'class extends import export from default async await try catch finally throw typeof instanceof in of this null undefined true false ' +
		'echo print foreach as public private protected static function array isset empty use namespace ' +
		'important and not only'
	).split( ' ' ) );
	var TOKEN = new RegExp( [
		'(\\/\\*[\\s\\S]*?\\*\\/|\\/\\/[^\\n]*|<!--[\\s\\S]*?-->)', // 1 comment
		'("(?:[^"\\\\]|\\\\.)*"|\'(?:[^\'\\\\]|\\\\.)*\'|`(?:[^`\\\\]|\\\\.)*`)',          // 2 string
		'(--[A-Za-z0-9_-]+|\\$[A-Za-z_][A-Za-z0-9_]*|@[A-Za-z-]+)',                       // 3 type: custom property, PHP var, at-rule
		'([A-Za-z_][A-Za-z0-9_-]*)(?=\\s*\\()',                                            // 4 function
		'(#[0-9a-fA-F]{3,8}\\b|\\b\\d+(?:\\.\\d+)?(?:px|em|rem|ch|%|vh|vw|ms|s|deg|fr)?\\b)', // 5 number
		'(<\\/?[A-Za-z][A-Za-z0-9-]*|\\/?>|[.#:]{1,2}[A-Za-z_-][A-Za-z0-9_-]*(?=[\\s,{:>\\[\\)]|$))', // 6 type: tag, selector, pseudo
		'([A-Za-z_][A-Za-z0-9_-]*)',                                                        // 7 word
		'([{}()\\[\\];:,.=+\\-*\\/<>!?&|^~%])'                                              // 8 punctuation
	].join( '|' ), 'g' );
	function escape( s ) {
		return s.replace( /&/g, '&amp;' ).replace( /</g, '&lt;' ).replace( />/g, '&gt;' );
	}
	function colour( text ) {
		var out = '';
		var last = 0;
		var m;
		TOKEN.lastIndex = 0;
		while ( ( m = TOKEN.exec( text ) ) ) {
			out += escape( text.slice( last, m.index ) );
			last = TOKEN.lastIndex;
			var kind = m[ 1 ] ? 'comment'
				: m[ 2 ] ? 'string'
				: m[ 3 ] ? 'type'
				: m[ 4 ] ? 'function'
				: m[ 5 ] ? 'number'
				: m[ 6 ] ? 'type'
				: m[ 7 ] ? ( KEYWORDS.has( m[ 7 ] ) ? 'keyword' : null )
				: 'punctuation';
			out += kind
				? '<span class="code-' + kind + '">' + escape( m[ 0 ] ) + '</span>'
				: escape( m[ 0 ] );
		}
		return out + escape( text.slice( last ) );
	}
	document.querySelectorAll( '.code-block pre code' ).forEach( function ( code ) {
		var lines = code.querySelectorAll( '.code-line' );
		if ( lines.length ) {
			var text = Array.prototype.map.call( lines, function ( l ) { return l.textContent; } ).join( '\n' );
			var coloured = colour( text );
			var open = null;
			var parts = coloured.split( '\n' );
			lines.forEach( function ( line, i ) {
				var html = parts[ i ] || '';
				if ( open ) { html = open + html; }
				var m = html.match( /<span class="([^"]+)">(?:(?!<\/span>).)*$/ );
				open = m ? '<span class="' + m[ 1 ] + '">' : null;
				if ( open ) { html += '</span>'; }
				line.innerHTML = html;
			} );
		} else {
			code.innerHTML = colour( code.textContent );
		}
	} );
} )();
