const defaultConfig = require( '@wordpress/scripts/config/webpack.config' );
const MiniCssExtractPlugin = require( 'mini-css-extract-plugin' );
const rtlcss = require( 'rtlcss' );
const webpack = require( 'webpack' );
const path = require( 'path' );

/**
 * Drop-in for @wordpress/scripts RtlCssPlugin that mirrors the CSS file path
 * (e.g. ../css/index.css → ../css/index-rtl.css) instead of always writing
 * relative to output.path.
 */
class PathAwareRtlCssPlugin {
	apply( compiler ) {
		compiler.hooks.compilation.tap( 'PathAwareRtlCssPlugin', ( compilation ) => {
			compilation.hooks.processAssets.tapAsync(
				{
					name: 'PathAwareRtlCssPlugin',
					stage: compilation.PROCESS_ASSETS_STAGE_OPTIMIZE,
				},
				( _chunks, callback ) => {
					Array.from( compilation.chunks ).forEach( ( chunk ) => {
						Array.from( chunk.files )
							.filter( ( f ) => path.extname( f ) === '.css' )
							.forEach( ( filename ) => {
								const src = compilation.assets[ filename ].source();
								const dst = rtlcss.process( src );
								const ext = path.extname( filename );
								const rtlFilename =
									filename.slice( 0, -ext.length ) + '-rtl' + ext;
								compilation.assets[ rtlFilename ] =
									new webpack.sources.RawSource( dst );
								chunk.files.add( rtlFilename );
							} );
					} );
					callback();
				}
			);
		} );
	}
}

const RtlCssPlugin = require(
	'./node_modules/@wordpress/scripts/plugins/rtlcss-webpack-plugin/index.js'
);

const plugins = defaultConfig.plugins
	.filter( ( plugin ) => ! ( plugin instanceof RtlCssPlugin ) )
	.map( ( plugin ) => {
		if ( plugin instanceof MiniCssExtractPlugin ) {
			return new MiniCssExtractPlugin( { filename: '../css/[name].css' } );
		}
		return plugin;
	} );

plugins.push( new PathAwareRtlCssPlugin() );

module.exports = {
	...defaultConfig,
	entry: {
		index: path.resolve( __dirname, 'src/Admin/resources/js/index.js' ),
	},
	output: {
		...defaultConfig.output,
		path: path.resolve( __dirname, 'assets/js' ),
	},
	plugins,
};
