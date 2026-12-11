// Datos de ejemplo de la demo estática: los mismos que database/inmobiliaria.sql
// (solo los publicados). En la versión PHP salen de MySQL; aquí van escritos a mano.
window.INMUEBLES = [
    {
        "id": 11,
        "referencia": "LA-1011",
        "titulo": "Piso de 4 habitaciones cerca de la universidad",
        "descripcion": "Piso amplio de cuatro habitaciones, perfecto para familias o para compartir. Dos baños, cocina grande con tendedero y calefacción central.",
        "operacion": "venta",
        "tipo": "piso",
        "zona": "Zona Universitaria",
        "direccion": "Avenida del Campus, 14",
        "precio": 215000,
        "superficie": 118,
        "habitaciones": 4,
        "banos": 2,
        "ascensor": true,
        "garaje": true,
        "terraza": false,
        "piscina": false,
        "energia": "D",
        "destacado": false,
        "fotos": [
            {
                "ruta": "https://picsum.photos/seed/la1011a/1200/800",
                "alt": "Salón amplio"
            },
            {
                "ruta": "https://picsum.photos/seed/la1011b/1200/800",
                "alt": "Cocina con tendedero"
            }
        ]
    },
    {
        "id": 10,
        "referencia": "LA-1010",
        "titulo": "Ático dúplex en el casco antiguo",
        "descripcion": "Ático de dos alturas con vigas vistas, dos terrazas y vistas a la catedral. Dos habitaciones y dos baños.",
        "operacion": "alquiler",
        "tipo": "atico",
        "zona": "Casco Antiguo",
        "direccion": "Plaza de la Catedral, 5",
        "precio": 980,
        "superficie": 85,
        "habitaciones": 2,
        "banos": 2,
        "ascensor": false,
        "garaje": false,
        "terraza": true,
        "piscina": false,
        "energia": "E",
        "destacado": false,
        "fotos": [
            {
                "ruta": "https://picsum.photos/seed/la1010a/1200/800",
                "alt": "Terraza con vistas a la catedral"
            },
            {
                "ruta": "https://picsum.photos/seed/la1010b/1200/800",
                "alt": "Salón abuhardillado"
            }
        ]
    },
    {
        "id": 9,
        "referencia": "LA-1009",
        "titulo": "Piso para entrar a vivir en el Ensanche",
        "descripcion": "Dos habitaciones, salón comedor y cocina office. Totalmente reformado hace dos años, con ventanas nuevas y calefacción individual.",
        "operacion": "venta",
        "tipo": "piso",
        "zona": "Ensanche",
        "direccion": "Calle Gran Vía, 61",
        "precio": 178000,
        "superficie": 72,
        "habitaciones": 2,
        "banos": 1,
        "ascensor": true,
        "garaje": false,
        "terraza": false,
        "piscina": false,
        "energia": "E",
        "destacado": false,
        "fotos": [
            {
                "ruta": "https://picsum.photos/seed/la1009a/1200/800",
                "alt": "Salón comedor reformado"
            },
            {
                "ruta": "https://picsum.photos/seed/la1009b/1200/800",
                "alt": "Cocina office"
            }
        ]
    },
    {
        "id": 8,
        "referencia": "LA-1008",
        "titulo": "Oficina moderna con 4 despachos",
        "descripcion": "Oficina en edificio empresarial con recepción, cuatro despachos, sala de reuniones y office. Fibra óptica y climatización.",
        "operacion": "alquiler",
        "tipo": "oficina",
        "zona": "Ensanche",
        "direccion": "Plaza de la Industria, 2",
        "precio": 1600,
        "superficie": 140,
        "habitaciones": 0,
        "banos": 2,
        "ascensor": true,
        "garaje": true,
        "terraza": false,
        "piscina": false,
        "energia": "B",
        "destacado": false,
        "fotos": [
            {
                "ruta": "https://picsum.photos/seed/la1008a/1200/800",
                "alt": "Sala de reuniones"
            },
            {
                "ruta": "https://picsum.photos/seed/la1008b/1200/800",
                "alt": "Zona de despachos"
            }
        ]
    },
    {
        "id": 7,
        "referencia": "LA-1007",
        "titulo": "Local comercial a pie de calle",
        "descripcion": "Local diáfano con escaparate de 8 metros en una calle muy transitada. Baño, salida de humos y persiana automática.",
        "operacion": "alquiler",
        "tipo": "local",
        "zona": "Centro",
        "direccion": "Calle del Comercio, 9",
        "precio": 1100,
        "superficie": 120,
        "habitaciones": 0,
        "banos": 1,
        "ascensor": false,
        "garaje": false,
        "terraza": false,
        "piscina": false,
        "energia": null,
        "destacado": false,
        "fotos": [
            {
                "ruta": "https://picsum.photos/seed/la1007a/1200/800",
                "alt": "Escaparate del local"
            },
            {
                "ruta": "https://picsum.photos/seed/la1007b/1200/800",
                "alt": "Interior diáfano"
            }
        ]
    },
    {
        "id": 6,
        "referencia": "LA-1006",
        "titulo": "Piso familiar frente al mar",
        "descripcion": "Primera línea de playa. Tres habitaciones, dos baños y terraza acristalada con vistas al mar. Urbanización con piscina comunitaria.",
        "operacion": "alquiler",
        "tipo": "piso",
        "zona": "Paseo Marítimo",
        "direccion": "Paseo Marítimo, 104",
        "precio": 1350,
        "superficie": 105,
        "habitaciones": 3,
        "banos": 2,
        "ascensor": true,
        "garaje": true,
        "terraza": true,
        "piscina": true,
        "energia": "C",
        "destacado": true,
        "fotos": [
            {
                "ruta": "https://picsum.photos/seed/la1006a/1200/800",
                "alt": "Vistas al mar desde la terraza"
            },
            {
                "ruta": "https://picsum.photos/seed/la1006b/1200/800",
                "alt": "Salón comedor"
            }
        ]
    },
    {
        "id": 5,
        "referencia": "LA-1005",
        "titulo": "Chalet con piscina y jardín en Las Lomas",
        "descripcion": "Chalet independiente en parcela de 600 m² con jardín, piscina y barbacoa. Cuatro habitaciones (una en planta baja), tres baños y garaje para dos coches.\nZona tranquila a 10 minutos del centro en coche.",
        "operacion": "venta",
        "tipo": "chalet",
        "zona": "Las Lomas",
        "direccion": "Camino de las Lomas, 21",
        "precio": 525000,
        "superficie": 230,
        "habitaciones": 4,
        "banos": 3,
        "ascensor": false,
        "garaje": true,
        "terraza": true,
        "piscina": true,
        "energia": "C",
        "destacado": true,
        "fotos": [
            {
                "ruta": "https://picsum.photos/seed/la1005a/1200/800",
                "alt": "Piscina y jardín"
            },
            {
                "ruta": "https://picsum.photos/seed/la1005b/1200/800",
                "alt": "Fachada del chalet"
            },
            {
                "ruta": "https://picsum.photos/seed/la1005c/1200/800",
                "alt": "Salón con chimenea"
            },
            {
                "ruta": "https://picsum.photos/seed/la1005d/1200/800",
                "alt": "Dormitorio en planta alta"
            }
        ]
    },
    {
        "id": 4,
        "referencia": "LA-1004",
        "titulo": "Casa de pueblo en el casco antiguo",
        "descripcion": "Casa de dos plantas con patio interior, vigas de madera vistas y muros de piedra. Tres habitaciones y dos baños.\nNecesita alguna actualización, pero tiene muchísimo encanto.",
        "operacion": "venta",
        "tipo": "casa",
        "zona": "Casco Antiguo",
        "direccion": "Calle del Pozo, 3",
        "precio": 198000,
        "superficie": 140,
        "habitaciones": 3,
        "banos": 2,
        "ascensor": false,
        "garaje": false,
        "terraza": true,
        "piscina": false,
        "energia": "F",
        "destacado": false,
        "fotos": [
            {
                "ruta": "https://picsum.photos/seed/la1004a/1200/800",
                "alt": "Fachada de piedra"
            },
            {
                "ruta": "https://picsum.photos/seed/la1004b/1200/800",
                "alt": "Patio interior"
            },
            {
                "ruta": "https://picsum.photos/seed/la1004c/1200/800",
                "alt": "Salón con vigas de madera"
            }
        ]
    },
    {
        "id": 3,
        "referencia": "LA-1003",
        "titulo": "Estudio reformado junto a la universidad",
        "descripcion": "Estudio práctico y recién reformado, ideal para estudiantes o como inversión. Amueblado, con cocina equipada y aire acondicionado.",
        "operacion": "alquiler",
        "tipo": "estudio",
        "zona": "Zona Universitaria",
        "direccion": "Calle de los Libros, 7",
        "precio": 620,
        "superficie": 38,
        "habitaciones": 0,
        "banos": 1,
        "ascensor": true,
        "garaje": false,
        "terraza": false,
        "piscina": false,
        "energia": "C",
        "destacado": false,
        "fotos": [
            {
                "ruta": "https://picsum.photos/seed/la1003a/1200/800",
                "alt": "Estudio amueblado"
            },
            {
                "ruta": "https://picsum.photos/seed/la1003b/1200/800",
                "alt": "Cocina del estudio"
            }
        ]
    },
    {
        "id": 2,
        "referencia": "LA-1002",
        "titulo": "Ático con terraza de 40 m² y vistas",
        "descripcion": "Ático de dos habitaciones con una terraza enorme orientada al sur. Salón con ventanal, cocina abierta y dos baños.\nPlaza de garaje y trastero incluidos en el precio.",
        "operacion": "venta",
        "tipo": "atico",
        "zona": "Ensanche",
        "direccion": "Avenida de la Libertad, 52",
        "precio": 389000,
        "superficie": 110,
        "habitaciones": 2,
        "banos": 2,
        "ascensor": true,
        "garaje": true,
        "terraza": true,
        "piscina": false,
        "energia": "B",
        "destacado": true,
        "fotos": [
            {
                "ruta": "https://picsum.photos/seed/la1002a/1200/800",
                "alt": "Terraza del ático"
            },
            {
                "ruta": "https://picsum.photos/seed/la1002b/1200/800",
                "alt": "Salón con ventanal"
            },
            {
                "ruta": "https://picsum.photos/seed/la1002c/1200/800",
                "alt": "Vistas desde la terraza"
            }
        ]
    },
    {
        "id": 1,
        "referencia": "LA-1001",
        "titulo": "Piso luminoso con balcones en el centro",
        "descripcion": "Piso exterior de tres habitaciones en un edificio clásico rehabilitado. Suelos de madera, techos altos y dos balcones a la calle principal.\nCocina independiente reformada y baño completo con plato de ducha. A dos minutos del metro y de todos los servicios.",
        "operacion": "venta",
        "tipo": "piso",
        "zona": "Centro",
        "direccion": "Calle Mayor, 18",
        "precio": 245000,
        "superficie": 95,
        "habitaciones": 3,
        "banos": 1,
        "ascensor": true,
        "garaje": false,
        "terraza": false,
        "piscina": false,
        "energia": "D",
        "destacado": true,
        "fotos": [
            {
                "ruta": "https://picsum.photos/seed/la1001a/1200/800",
                "alt": "Salón con balcones a la calle"
            },
            {
                "ruta": "https://picsum.photos/seed/la1001b/1200/800",
                "alt": "Cocina reformada"
            },
            {
                "ruta": "https://picsum.photos/seed/la1001c/1200/800",
                "alt": "Dormitorio principal"
            }
        ]
    }
]
