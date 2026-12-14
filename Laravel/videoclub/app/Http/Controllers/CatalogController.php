<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CatalogController extends Controller
{
    private $arrayPeliculas = array(
		array(
			'title' => 'El padrino',
			'year' => '1972', 
			'director' => 'Francis Ford Coppola', 
			'poster' => 'https://external-content.duckduckgo.com/iu/?u=https%3A%2F%2Fhttp2.mlstatic.com%2FD_NQ_NP_690617-MLC78662496840_092024-O.webp&f=1&nofb=1&ipt=0d285026e72ace32d3f829e02a7133255bc4585f68e99d921026a16888c32927&ipo=images', 
			'rented' => false, 
			'synopsis' => 'Don Vito Corleone (Marlon Brando) es el respetado y temido jefe de una de las cinco familias de la mafia de Nueva York. Tiene cuatro hijos: Connie (Talia Shire), el impulsivo Sonny (James Caan), el pusilánime Freddie (John Cazale) y Michael (Al Pacino), que no quiere saber nada de los negocios de su padre. Cuando Corleone, en contra de los consejos de \'Il consigliere\' Tom Hagen (Robert Duvall), se niega a intervenir en el negocio de las drogas, el jefe de otra banda ordena su asesinato. Empieza entonces una violenta y cruenta guerra entre las familias mafiosas.'
		),
		array(
			'title' => 'El Padrino. Parte II',
			'year' => '1974', 
			'director' => 'Francis Ford Coppola', 
			'poster' => 'https://external-content.duckduckgo.com/iu/?u=https%3A%2F%2Fwww.themoviedb.org%2Ft%2Fp%2Foriginal%2Fhek3koDUyRQk7FIhPXsa6mT2Zc3.jpg&f=1&nofb=1&ipt=c65c34e5e004c77837aeb24737cb353ee586bfdfc26435c3783242894e56ccfb&ipo=images', 
			'rented' => false, 
			'synopsis' => 'Continuación de la historia de los Corleone por medio de dos historias paralelas: la elección de Michael Corleone como jefe de los negocios familiares y los orígenes del patriarca, el ya fallecido Don Vito, primero en Sicilia y luego en Estados Unidos, donde, empezando desde abajo, llegó a ser un poderosísimo jefe de la mafia de Nueva York.'
		),
		array(
			'title' => 'La lista de Schindler',
			'year' => '1993', 
			'director' => 'Steven Spielberg', 
			'poster' => 'https://external-content.duckduckgo.com/iu/?u=https%3A%2F%2Felfinalde.s3-accelerate.amazonaws.com%2F2016%2F02%2Ff1faQoRj4bhoseJBkHqjrVxn7kC-717x1024.jpg&f=1&nofb=1&ipt=2429c24c078722a6d97794bbca1368a86114cbf55f08311cce25f6d205a7d1fe&ipo=images', 
			'rented' => false, 
			'synopsis' => 'Segunda Guerra Mundial (1939-1945). Oskar Schindler (Liam Neeson), un hombre de enorme astucia y talento para las relaciones públicas, organiza un ambicioso plan para ganarse la simpatía de los nazis. Después de la invasión de Polonia por los alemanes (1939), consigue, gracias a sus relaciones con los nazis, la propiedad de una fábrica de Cracovia. Allí emplea a cientos de operarios judíos, cuya explotación le hace prosperar rápidamente. Su gerente (Ben Kingsley), también judío, es el verdadero director en la sombra, pues Schindler carece completamente de conocimientos para dirigir una empresa.'
		),
		array(
			'title' => 'Pulp Fiction',
			'year' => '1994', 
			'director' => 'Quentin Tarantino', 
			'poster' => 'https://external-content.duckduckgo.com/iu/?u=https%3A%2F%2Fcdn.kinocheck.com%2Fi%2Fj7qxa1uc8s.jpg&f=1&nofb=1&ipt=2c4ace95a71bc983364fabe42c6040be60111f29e0569ead579c7594b67222e7&ipo=images', 
			'rented' => true, 
			'synopsis' => 'Jules y Vincent, dos asesinos a sueldo con muy pocas luces, trabajan para Marsellus Wallace. Vincent le confiesa a Jules que Marsellus le ha pedido que cuide de Mia, su mujer. Jules le recomienda prudencia porque es muy peligroso sobrepasarse con la novia del jefe. Cuando llega la hora de trabajar, ambos deben ponerse manos a la obra. Su misión: recuperar un misterioso maletín. '
		),
		array(
			'title' => 'Cadena perpetua',
			'year' => '1994', 
			'director' => 'Frank Darabont', 
			'poster' => 'https://external-content.duckduckgo.com/iu/?u=https%3A%2F%2Fmedia.fstatic.com%2FhAFPPl0CbdBAIqZkANuq2DFzGhE%3D%2F322x478%2Fsmart%2Ffilters%3Aformat(webp)%2Fmedia%2Fmovies%2Fcovers%2F2022%2F09%2FMV5BNGM3YmQ3MzAtMTVmOS00MWY5LWIxZjYtODg1ZTQyY2E5YjQwXkEyXkFqcGdeQX_czt5XDK.jpg&f=1&nofb=1&ipt=8f6caffffff3161c75de330d70faccd684efba3bbe5d02faee0079f650194bc2&ipo=images', 
			'rented' => true, 
			'synopsis' => 'Acusado del asesinato de su mujer, Andrew Dufresne (Tim Robbins), tras ser condenado a cadena perpetua, es enviado a la cárcel de Shawshank. Con el paso de los años conseguirá ganarse la confianza del director del centro y el respeto de sus compañeros de prisión, especialmente de Red (Morgan Freeman), el jefe de la mafia de los sobornos.'
		),
		array(
			'title' => 'El golpe',
			'year' => '1973', 
			'director' => 'George Roy Hill', 
			'poster' => 'https://external-content.duckduckgo.com/iu/?u=https%3A%2F%2Fmx.web.img3.acsta.net%2Fr_1280_720%2Fpictures%2F14%2F03%2F27%2F13%2F16%2F401621.jpg&f=1&nofb=1&ipt=70c30892f494a234ffa3ec55d52cd270fc808df47f0b7fc33119883d008e083d&ipo=images', 
			'rented' => false, 
			'synopsis' => 'Chicago, años treinta. Redford y Newman son dos timadores que deciden vengar la muerte de un viejo y querido colega, asesinado por orden de un poderoso gángster (Robert Shaw). Para ello urdirán un ingenioso y complicado plan con la ayuda de todos sus amigos y conocidos.'
		),
		array(
			'title' => 'La vida es bella',
			'year' => '1997', 
			'director' => 'Roberto Benigni', 
			'poster' => 'https://external-content.duckduckgo.com/iu/?u=https%3A%2F%2Fc8.alamy.com%2Fcomp%2FB7XCMY%2Fla-vita-bella-life-is-beautiful-year-1997-italy-roberto-benigni-giorgio-B7XCMY.jpg&f=1&nofb=1&ipt=fa7a57dfc1d733c1e1837a168cacfe77b28fd8ec379ea35a659a7c38906c0b20&ipo=images', 
			'rented' => true, 
			'synopsis' => 'En 1939, a punto de estallar la Segunda Guerra Mundial (1939-1945), el extravagante Guido llega a Arezzo (Toscana) con la intención de abrir una librería. Allí conoce a Dora y, a pesar de que es la prometida del fascista Ferruccio, se casa con ella y tiene un hijo. Al estallar la guerra, los tres son internados en un campo de exterminio, donde Guido hará lo imposible para hacer creer a su hijo que la terrible situación que están padeciendo es tan sólo un juego.'
		),
		array(
			'title' => 'Uno de los nuestros',
			'year' => '1990', 
			'director' => 'Martin Scorsese', 
			'poster' => 'https://external-content.duckduckgo.com/iu/?u=https%3A%2F%2Fimages.justwatch.com%2Fposter%2F237940076%2Fs718%2Funo-de-los-nuestros.jpg&f=1&nofb=1&ipt=1bca99de0e2d52e81d1cbbc5bc21d30dfd5801746b07e51138c266a3ef5d9197&ipo=images', 
			'rented' => false, 
			'synopsis' => 'Henry Hill, hijo de padre irlandés y madre siciliana, vive en Brooklyn y se siente fascinado por la vida que llevan los gángsters de su barrio, donde la mayoría de los vecinos son inmigrantes. Paul Cicero, el patriarca de la familia Pauline, es el protector del barrio. A los trece años, Henry decide abandonar la escuela y entrar a formar parte de la organización mafiosa como chico de los recados; muy pronto se gana la confianza de sus jefes, gracias a lo cual irá subiendo de categoría. '
		),
		array(
			'title' => 'Alguien voló sobre el nido del cuco',
			'year' => '1975', 
			'director' => 'Milos Forman', 
			'poster' => 'https://external-content.duckduckgo.com/iu/?u=https%3A%2F%2Ftse3.mm.bing.net%2Fth%2Fid%2FOIP.mNZMoO6q3BeeFml9OawvVwHaKd%3Fr%3D0%26pid%3DApi&f=1&ipt=8ad12cb9baf0b6de5b5116cb2aa6b95d791947d705b36d1aacd5e2aa9c038d34&ipo=images', 
			'rented' => false, 
			'synopsis' => 'Randle McMurphy (Jack Nicholson), un hombre condenado por asalto, y un espíritu libre que vive contracorriente, es recluido en un hospital psiquiátrico. La inflexible disciplina del centro acentúa su contagiosa tendencia al desorden, que acabará desencadenando una guerra entre los pacientes y el personal de la clínica con la fría y severa enfermera Ratched (Louise Fletcher) a la cabeza. La suerte de cada paciente del pabellón está en juego.'
		),
		array(
			'title' => 'American History X',
			'year' => '1998', 
			'director' => 'Tony Kaye', 
			'poster' => 'https://external-content.duckduckgo.com/iu/?u=https%3A%2F%2Fwww.dvdsreleasedates.com%2Fposters%2F800%2FA%2FAmerican-History-X-1998-movie-poster.jpg&f=1&nofb=1&ipt=18a68d857d4217b2ccaa804a1a67bf7ce0ec519ae3b94360aa11c99eaef4e1dd&ipo=images', 
			'rented' => false, 
			'synopsis' => 'Derek (Edward Norton), un joven "skin head" californiano de ideología neonazi, fue encarcelado por asesinar a un negro que pretendía robarle su furgoneta. Cuando sale de prisión y regresa a su barrio dispuesto a alejarse del mundo de la violencia, se encuentra con que su hermano pequeño (Edward Furlong), para quien Derek es el modelo a seguir, sigue el mismo camino que a él lo condujo a la cárcel.'
		),
		array(
			'title' => 'Sin perdón',
			'year' => '1992', 
			'director' => 'Clint Eastwood', 
			'poster' => 'https://external-content.duckduckgo.com/iu/?u=https%3A%2F%2Ftse1.mm.bing.net%2Fth%2Fid%2FOIP.69YDLooxogGb_YCmF_gcYgHaKh%3Fr%3D0%26pid%3DApi&f=1&ipt=b14121212b918191c6193858a3365c1378eaeb98a58a718df92b1086989164d5&ipo=images', 
			'rented' => false, 
			'synopsis' => 'William Munny (Clint Eastwood) es un pistolero retirado, viudo y padre de familia, que tiene dificultades económicas para sacar adelante a su hijos. Su única salida es hacer un último trabajo. En compañía de un viejo colega (Morgan Freeman) y de un joven inexperto (Jaimz Woolvett), Munny tendrá que matar a dos hombres que cortaron la cara a una prostituta.'
		),
		array(
			'title' => 'El precio del poder',
			'year' => '1983', 
			'director' => 'Brian De Palma', 
			'poster' => 'https://external-content.duckduckgo.com/iu/?u=https%3A%2F%2F2.bp.blogspot.com%2F_z1gvOc8m5Q8%2FTTQs6B1nwyI%2FAAAAAAAABoc%2F73JxSAXkFfs%2Fs1600%2FEl_precio_del_poder.jpg&f=1&nofb=1&ipt=8d33520cccb9b2078039d4f377e7cf16b6c68ce234ba858b3fcfb8873c69e5ca&ipo=images', 
			'rented' => false, 
			'synopsis' => 'Tony Montana es un emigrante cubano frío y sanguinario que se instala en Miami con el propósito de convertirse en un gángster importante. Con la colaboración de su amigo Manny Rivera inicia una fulgurante carrera delictiva con el objetivo de acceder a la cúpula de una organización de narcos.'
		),
		array(
			'title' => 'El pianista',
			'year' => '2002', 
			'director' => 'Roman Polanski', 
			'poster' => 'https://external-content.duckduckgo.com/iu/?u=https%3A%2F%2Fimagenes.gatotv.com%2Fcategorias%2Fpeliculas%2Fposters%2Fel_pianista.png&f=1&nofb=1&ipt=e153b613b4e510e43d7612b03f8b23cbb8918e49616d84a2750ae3ba5cecc405&ipo=images', 
			'rented' => true, 
			'synopsis' => 'Wladyslaw Szpilman, un brillante pianista polaco de origen judío, vive con su familia en el ghetto de Varsovia. Cuando, en 1939, los alemanes invaden Polonia, consigue evitar la deportación gracias a la ayuda de algunos amigos. Pero tendrá que vivir escondido y completamente aislado durante mucho tiempo, y para sobrevivir tendrá que afrontar constantes peligros.'
		),
		array(
			'title' => 'Seven',
			'year' => '1995', 
			'director' => 'David Fincher', 
			'poster' => 'https://external-content.duckduckgo.com/iu/?u=https%3A%2F%2Fposterspy.com%2Fwp-content%2Fuploads%2F2024%2F05%2FSeven-Instagram.jpg&f=1&nofb=1&ipt=18e239a72c54278bd2c449e485d1f64b505db3179f11493fa725e3823f26be51&ipo=images', 
			'rented' => true, 
			'synopsis' => 'El veterano teniente Somerset (Morgan Freeman), del departamento de homicidios, está a punto de jubilarse y ser reemplazado por el ambicioso e impulsivo detective David Mills (Brad Pitt). Ambos tendrán que colaborar en la resolución de una serie de asesinatos cometidos por un psicópata que toma como base la relación de los siete pecados capitales: gula, pereza, soberbia, avaricia, envidia, lujuria e ira. Los cuerpos de las víctimas, sobre los que el asesino se ensaña de manera impúdica, se convertirán para los policías en un enigma que les obligará a viajar al horror y la barbarie más absoluta.'
		),
		array(
			'title' => 'El silencio de los corderos',
			'year' => '1991', 
			'director' => 'Jonathan Demme', 
			'poster' => 'https://external-content.duckduckgo.com/iu/?u=http%3A%2F%2Fcartelesmix.es%2Fcartelesdecine%2Fwp-content%2Fuploads%2F2018%2F03%2Fsilenciocorderos91002.jpg&f=1&nofb=1&ipt=dfeed9f7a213fb97afe79ba378a5f138ab15609b8b75a0426cc2da69fd7f5626&ipo=images', 
			'rented' => false, 
			'synopsis' => 'El FBI busca a "Buffalo Bill", un asesino en serie que mata a sus víctimas, todas adolescentes, después de prepararlas minuciosamente y arrancarles la piel. Para poder atraparlo recurren a Clarice Starling, una brillante licenciada universitaria, experta en conductas psicópatas, que aspira a formar parte del FBI. Siguiendo las instrucciones de su jefe, Jack Crawford, Clarice visita la cárcel de alta seguridad donde el gobierno mantiene encerrado a Hannibal Lecter, antiguo psicoanalista y asesino, dotado de una inteligencia superior a la normal. Su misión será intentar sacarle información sobre los patrones de conducta de "Buffalo Bill".'
		),
		array(
			'title' => 'La naranja mecánica',
			'year' => '1971', 
			'director' => 'Stanley Kubrick', 
			'poster' => 'https://external-content.duckduckgo.com/iu/?u=https%3A%2F%2Fcdn.culturagenial.com%2Fes%2Fimagenes%2F1971-a-clockwork-orange.jpg&f=1&nofb=1&ipt=b6ba98091ffe047620c267a15584a6a417234ec9a12cef25580e6bd6cb196f5f&ipo=images', 
			'rented' => false, 
			'synopsis' => 'Gran Bretaña, en un futuro indeterminado. Alex (Malcolm McDowell) es un joven muy agresivo que tiene dos pasiones: la violencia desaforada y Beethoven. Es el jefe de la banda de los drugos, que dan rienda suelta a sus instintos más salvajes apaleando, violando y aterrorizando a la población. Cuando esa escalada de terror llega hasta el asesinato, Alex es detenido y, en prisión, se someterá voluntariamente a una innovadora experiencia de reeducación que pretende anular drásticamente cualquier atisbo de conducta antisocial.'
		),
		array(
			'title' => 'La chaqueta metálica',
			'year' => '1987', 
			'director' => 'Stanley Kubrick', 
			'poster' => 'https://external-content.duckduckgo.com/iu/?u=https%3A%2F%2Fwww.tuposter.com%2Fpub%2Fmedia%2Fcatalog%2Fproduct%2Fcache%2F71d04d62b2100522587d43c930e8a36b%2Fl%2Fa%2Fla_chaqueta_met_lica_poster_gran_formato.png&f=1&nofb=1&ipt=b46159843a6876166aad26605756eb87e863104741b8e355462accadad4f0444&ipo=images', 
			'rented' => true, 
			'synopsis' => 'Un grupo de reclutas se prepara en Parish Island, centro de entrenamiento de la marina norteamericana. Allí está el sargento Hartman, duro e implacable, cuya única misión en la vida es endurecer el cuerpo y el alma de los novatos, para que puedan defenderse del enemigo. Pero no todos los jóvenes están preparados para soportar sus métodos. '
		),
		array(
			'title' => 'Blade Runner',
			'year' => '1982', 
			'director' => 'Ridley Scott', 
			'poster' => 'https://external-content.duckduckgo.com/iu/?u=https%3A%2F%2Foriginalvintagemovieposters.com%2Fwp-content%2Fuploads%2F2017%2F08%2FBlade-Runner-6053.jpg&f=1&nofb=1&ipt=650bdb4fbb7f8e08e9656b144a931508e349d17d774399d0bd20153cdfc1ba2c&ipo=images', 
			'rented' => true, 
			'synopsis' => 'A principios del siglo XXI, la poderosa Tyrell Corporation creó, gracias a los avances de la ingeniería genética, un robot llamado Nexus 6, un ser virtualmente idéntico al hombre pero superior a él en fuerza y agilidad, al que se dio el nombre de Replicante. Estos robots trabajaban como esclavos en las colonias exteriores de la Tierra. Después de la sangrienta rebelión de un equipo de Nexus-6, los Replicantes fueron desterrados de la Tierra. Brigadas especiales de policía, los Blade Runners, tenían órdenes de matar a todos los que no hubieran acatado la condena. Pero a esto no se le llamaba ejecución, se le llamaba "retiro". '
		),
		array(
			'title' => 'Taxi Driver',
			'year' => '1976', 
			'director' => 'Martin Scorsese', 
			'poster' => 'https://external-content.duckduckgo.com/iu/?u=https%3A%2F%2Fi.pinimg.com%2Foriginals%2F0a%2Fcd%2Faf%2F0acdaf12d89d792d6668323447a03ec8.jpg&f=1&nofb=1&ipt=fa3d07cd5286576b0570c3a3c67ed8dd6ecbdb44a612ca55a53c7f86dc767c05&ipo=images', 
			'rented' => false, 
			'synopsis' => 'Para sobrellevar el insomnio crónico que sufre desde su regreso de Vietnam, Travis Bickle (Robert De Niro) trabaja como taxista nocturno en Nueva York. Es un hombre insociable que apenas tiene contacto con los demás, se pasa los días en el cine y vive prendado de Betsy (Cybill Shepherd), una atractiva rubia que trabaja como voluntaria en una campaña política. Pero lo que realmente obsesiona a Travis es comprobar cómo la violencia, la sordidez y la desolación dominan la ciudad. Y un día decide pasar a la acción.'
		),
		array(
			'title' => 'El club de la lucha',
			'year' => '1999', 
			'director' => 'David Fincher', 
			'poster' => 'https://external-content.duckduckgo.com/iu/?u=https%3A%2F%2Fstatic.kinoafisha.info%2Fk%2Fmovie_posters%2F800x1200%2Fupload%2Fmovie_posters%2F3%2F3%2F6%2F3963633%2F586356241653464843.jpg&f=1&nofb=1&ipt=44567385b7fffb7451fe23df09dfac9fb9b6db671b1d64be7cbd6f4e3755c814&ipo=images', 
			'rented' => true, 
			'synopsis' => 'Un joven hastiado de su gris y monótona vida lucha contra el insomnio. En un viaje en avión conoce a un carismático vendedor de jabón que sostiene una teoría muy particular: el perfeccionismo es cosa de gentes débiles; sólo la autodestrucción hace que la vida merezca la pena. Ambos deciden entonces fundar un club secreto de lucha, donde poder descargar sus frustaciones y su ira, que tendrá un éxito arrollador.'
		)
	);

    public function getIndex()
    {
        return view('catalog.index', ['arrayPeliculas' => $this->arrayPeliculas]);
    }

    public function getShow(string $id)
    {
        return view('catalog.show', [
            'pelicula' => $this->arrayPeliculas[$id],
            'id' => $id,
        ]);
    }

    public function getCreate()
    {
        return view('catalog.create');
    }

    public function getEdit(string $id)
    {
        return view('catalog.edit', ['id' => $id]);
    }
}
