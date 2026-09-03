--
-- PostgreSQL database dump
--

\restrict sOUVjDh0tZrKOC5ErNxopZ2JItLbUshavrtodP5xgmF96yq0anbf8VPVByM37b9

-- Dumped from database version 18.0
-- Dumped by pg_dump version 18.0

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET transaction_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

ALTER TABLE IF EXISTS ONLY public.ventas DROP CONSTRAINT IF EXISTS fk_ventas_usuario;
ALTER TABLE IF EXISTS ONLY public.ventas DROP CONSTRAINT IF EXISTS fk_ventas_caja;
ALTER TABLE IF EXISTS ONLY public.venta_pagos DROP CONSTRAINT IF EXISTS fk_venta_pagos_venta;
ALTER TABLE IF EXISTS ONLY public.venta_detalle DROP CONSTRAINT IF EXISTS fk_venta_detalle_venta;
ALTER TABLE IF EXISTS ONLY public.venta_detalle DROP CONSTRAINT IF EXISTS fk_venta_detalle_producto;
ALTER TABLE IF EXISTS ONLY public.stock DROP CONSTRAINT IF EXISTS fk_stock_producto;
ALTER TABLE IF EXISTS ONLY public.stock_movimientos DROP CONSTRAINT IF EXISTS fk_sm_usuario;
ALTER TABLE IF EXISTS ONLY public.stock_movimientos DROP CONSTRAINT IF EXISTS fk_sm_producto;
ALTER TABLE IF EXISTS ONLY public.movimientos_caja DROP CONSTRAINT IF EXISTS fk_movimientos_venta;
ALTER TABLE IF EXISTS ONLY public.movimientos_caja DROP CONSTRAINT IF EXISTS fk_movimientos_usuario;
ALTER TABLE IF EXISTS ONLY public.movimientos_caja DROP CONSTRAINT IF EXISTS fk_movimientos_caja;
ALTER TABLE IF EXISTS ONLY public.facturas DROP CONSTRAINT IF EXISTS fk_facturas_venta;
ALTER TABLE IF EXISTS ONLY public.factura_detalle DROP CONSTRAINT IF EXISTS fk_factura_detalle_factura;
ALTER TABLE IF EXISTS ONLY public.cajas DROP CONSTRAINT IF EXISTS fk_cajas_usuario_cierre;
ALTER TABLE IF EXISTS ONLY public.cajas DROP CONSTRAINT IF EXISTS fk_cajas_usuario_apertura;
DROP INDEX IF EXISTS public.idx_ventas_usuario;
DROP INDEX IF EXISTS public.idx_ventas_fecha;
DROP INDEX IF EXISTS public.idx_ventas_estado;
DROP INDEX IF EXISTS public.idx_ventas_caja;
DROP INDEX IF EXISTS public.idx_venta_pagos_venta;
DROP INDEX IF EXISTS public.idx_venta_detalle_venta;
DROP INDEX IF EXISTS public.idx_venta_detalle_producto;
DROP INDEX IF EXISTS public.idx_movimientos_venta;
DROP INDEX IF EXISTS public.idx_movimientos_usuario;
DROP INDEX IF EXISTS public.idx_movimientos_fecha;
DROP INDEX IF EXISTS public.idx_movimientos_caja;
DROP INDEX IF EXISTS public.idx_cajas_usuario_cierre;
DROP INDEX IF EXISTS public.idx_cajas_usuario_apertura;
DROP INDEX IF EXISTS public.idx_cajas_usuario_abierta;
DROP INDEX IF EXISTS public.idx_cajas_estado;
ALTER TABLE IF EXISTS ONLY public.ventas DROP CONSTRAINT IF EXISTS ventas_pkey;
ALTER TABLE IF EXISTS ONLY public.venta_pagos DROP CONSTRAINT IF EXISTS venta_pagos_pkey;
ALTER TABLE IF EXISTS ONLY public.venta_detalle DROP CONSTRAINT IF EXISTS venta_detalle_pkey;
ALTER TABLE IF EXISTS ONLY public.usuarios DROP CONSTRAINT IF EXISTS usuarios_usuario_key;
ALTER TABLE IF EXISTS ONLY public.usuarios DROP CONSTRAINT IF EXISTS usuarios_pkey;
ALTER TABLE IF EXISTS ONLY public.stock DROP CONSTRAINT IF EXISTS stock_pro_cod_key;
ALTER TABLE IF EXISTS ONLY public.stock DROP CONSTRAINT IF EXISTS stock_pkey;
ALTER TABLE IF EXISTS ONLY public.stock_movimientos DROP CONSTRAINT IF EXISTS stock_movimientos_pkey;
ALTER TABLE IF EXISTS ONLY public.productos DROP CONSTRAINT IF EXISTS productos_pkey;
ALTER TABLE IF EXISTS ONLY public.productos DROP CONSTRAINT IF EXISTS productos_codigo_barra_key;
ALTER TABLE IF EXISTS ONLY public.movimientos_caja DROP CONSTRAINT IF EXISTS movimientos_caja_pkey;
ALTER TABLE IF EXISTS ONLY public.facturas DROP CONSTRAINT IF EXISTS facturas_pkey;
ALTER TABLE IF EXISTS ONLY public.facturacion_config DROP CONSTRAINT IF EXISTS facturacion_config_pkey;
ALTER TABLE IF EXISTS ONLY public.factura_detalle DROP CONSTRAINT IF EXISTS factura_detalle_pkey;
ALTER TABLE IF EXISTS ONLY public.cajas DROP CONSTRAINT IF EXISTS cajas_pkey;
ALTER TABLE IF EXISTS public.ventas ALTER COLUMN venta_id DROP DEFAULT;
ALTER TABLE IF EXISTS public.venta_pagos ALTER COLUMN venta_pago_id DROP DEFAULT;
ALTER TABLE IF EXISTS public.venta_detalle ALTER COLUMN venta_detalle_id DROP DEFAULT;
ALTER TABLE IF EXISTS public.usuarios ALTER COLUMN id_usuario DROP DEFAULT;
ALTER TABLE IF EXISTS public.stock ALTER COLUMN stock_id DROP DEFAULT;
ALTER TABLE IF EXISTS public.movimientos_caja ALTER COLUMN movimiento_id DROP DEFAULT;
ALTER TABLE IF EXISTS public.facturas ALTER COLUMN factura_id DROP DEFAULT;
ALTER TABLE IF EXISTS public.facturacion_config ALTER COLUMN config_id DROP DEFAULT;
ALTER TABLE IF EXISTS public.factura_detalle ALTER COLUMN factura_detalle_id DROP DEFAULT;
ALTER TABLE IF EXISTS public.cajas ALTER COLUMN caja_id DROP DEFAULT;
DROP SEQUENCE IF EXISTS public.ventas_venta_id_seq;
DROP TABLE IF EXISTS public.ventas;
DROP SEQUENCE IF EXISTS public.venta_pagos_venta_pago_id_seq;
DROP TABLE IF EXISTS public.venta_pagos;
DROP SEQUENCE IF EXISTS public.venta_detalle_venta_detalle_id_seq;
DROP TABLE IF EXISTS public.venta_detalle;
DROP SEQUENCE IF EXISTS public.usuarios_id_usuario_seq;
DROP TABLE IF EXISTS public.usuarios;
DROP SEQUENCE IF EXISTS public.stock_stock_id_seq;
DROP TABLE IF EXISTS public.stock_movimientos;
DROP TABLE IF EXISTS public.stock;
DROP TABLE IF EXISTS public.productos;
DROP SEQUENCE IF EXISTS public.movimientos_caja_movimiento_id_seq;
DROP TABLE IF EXISTS public.movimientos_caja;
DROP SEQUENCE IF EXISTS public.facturas_factura_id_seq;
DROP TABLE IF EXISTS public.facturas;
DROP SEQUENCE IF EXISTS public.facturacion_config_config_id_seq;
DROP TABLE IF EXISTS public.facturacion_config;
DROP SEQUENCE IF EXISTS public.factura_detalle_factura_detalle_id_seq;
DROP TABLE IF EXISTS public.factura_detalle;
DROP SEQUENCE IF EXISTS public.cajas_caja_id_seq;
DROP TABLE IF EXISTS public.cajas;
SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- Name: cajas; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.cajas (
    caja_id bigint NOT NULL,
    usuario_apertura_id integer NOT NULL,
    fecha_apertura timestamp without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    monto_inicial integer DEFAULT 0 NOT NULL,
    fecha_cierre timestamp without time zone,
    usuario_cierre_id integer,
    monto_cierre integer,
    estado character(1) DEFAULT 'A'::bpchar NOT NULL,
    observacion character varying(500),
    monto_esperado integer,
    diferencia integer,
    CONSTRAINT cajas_estado_ck CHECK ((estado = ANY (ARRAY['A'::bpchar, 'C'::bpchar]))),
    CONSTRAINT cajas_monto_cierre_ck CHECK (((monto_cierre IS NULL) OR (monto_cierre >= 0))),
    CONSTRAINT cajas_monto_inicial_ck CHECK ((monto_inicial >= 0))
);


ALTER TABLE public.cajas OWNER TO postgres;

--
-- Name: cajas_caja_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.cajas_caja_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.cajas_caja_id_seq OWNER TO postgres;

--
-- Name: cajas_caja_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.cajas_caja_id_seq OWNED BY public.cajas.caja_id;


--
-- Name: factura_detalle; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.factura_detalle (
    factura_detalle_id bigint NOT NULL,
    factura_id bigint NOT NULL,
    pro_cod bigint,
    descripcion character varying(300) NOT NULL,
    cantidad numeric(12,2) NOT NULL,
    precio_unitario integer NOT NULL,
    exenta integer DEFAULT 0 NOT NULL,
    gravada_5 integer DEFAULT 0 NOT NULL,
    gravada_10 integer DEFAULT 0 NOT NULL,
    subtotal integer NOT NULL,
    CONSTRAINT factura_detalle_cantidad_ck CHECK ((cantidad > (0)::numeric)),
    CONSTRAINT factura_detalle_precio_ck CHECK ((precio_unitario >= 0))
);


ALTER TABLE public.factura_detalle OWNER TO postgres;

--
-- Name: factura_detalle_factura_detalle_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.factura_detalle_factura_detalle_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.factura_detalle_factura_detalle_id_seq OWNER TO postgres;

--
-- Name: factura_detalle_factura_detalle_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.factura_detalle_factura_detalle_id_seq OWNED BY public.factura_detalle.factura_detalle_id;


--
-- Name: facturacion_config; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.facturacion_config (
    config_id bigint NOT NULL,
    nombre_negocio character varying(200) NOT NULL,
    actividad character varying(500),
    propietario character varying(200),
    ruc character varying(20) NOT NULL,
    direccion character varying(300),
    telefono character varying(50),
    ciudad character varying(100),
    timbrado character varying(20) NOT NULL,
    fecha_inicio_vigencia date NOT NULL,
    fecha_fin_vigencia date NOT NULL,
    establecimiento character varying(3) NOT NULL,
    punto_expedicion character varying(3) NOT NULL,
    ultimo_numero_factura integer DEFAULT 0 NOT NULL,
    CONSTRAINT facturacion_config_ultimo_numero_ck CHECK ((ultimo_numero_factura >= 0))
);


ALTER TABLE public.facturacion_config OWNER TO postgres;

--
-- Name: facturacion_config_config_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.facturacion_config_config_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.facturacion_config_config_id_seq OWNER TO postgres;

--
-- Name: facturacion_config_config_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.facturacion_config_config_id_seq OWNED BY public.facturacion_config.config_id;


--
-- Name: facturas; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.facturas (
    factura_id bigint NOT NULL,
    venta_id bigint NOT NULL,
    fecha_emision timestamp without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    numero_factura integer NOT NULL,
    establecimiento character varying(3) NOT NULL,
    punto_expedicion character varying(3) NOT NULL,
    timbrado character varying(20) NOT NULL,
    cliente_nombre character varying(200) NOT NULL,
    cliente_documento character varying(30) NOT NULL,
    cliente_direccion character varying(300),
    cliente_telefono character varying(50),
    condicion_venta character(1) DEFAULT 'C'::bpchar NOT NULL,
    total integer NOT NULL,
    total_exenta integer DEFAULT 0 NOT NULL,
    total_iva_5 integer DEFAULT 0 NOT NULL,
    total_iva_10 integer DEFAULT 0 NOT NULL,
    total_iva integer DEFAULT 0 NOT NULL,
    estado character(1) DEFAULT 'A'::bpchar NOT NULL,
    CONSTRAINT facturas_condicion_venta_ck CHECK ((condicion_venta = ANY (ARRAY['C'::bpchar, 'R'::bpchar]))),
    CONSTRAINT facturas_estado_ck CHECK ((estado = ANY (ARRAY['A'::bpchar, 'N'::bpchar]))),
    CONSTRAINT facturas_total_ck CHECK ((total >= 0))
);


ALTER TABLE public.facturas OWNER TO postgres;

--
-- Name: facturas_factura_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.facturas_factura_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.facturas_factura_id_seq OWNER TO postgres;

--
-- Name: facturas_factura_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.facturas_factura_id_seq OWNED BY public.facturas.factura_id;


--
-- Name: movimientos_caja; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.movimientos_caja (
    movimiento_id bigint NOT NULL,
    caja_id bigint NOT NULL,
    usuario_id integer NOT NULL,
    venta_id bigint,
    fecha_movimiento timestamp without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    tipo character(1) NOT NULL,
    forma_pago character(1),
    monto integer NOT NULL,
    descripcion character varying(500),
    CONSTRAINT movimientos_caja_forma_pago_ck CHECK (((forma_pago IS NULL) OR (forma_pago = ANY (ARRAY['E'::bpchar, 'T'::bpchar])))),
    CONSTRAINT movimientos_caja_monto_ck CHECK ((monto > 0)),
    CONSTRAINT movimientos_caja_tipo_ck CHECK ((tipo = ANY (ARRAY['I'::bpchar, 'E'::bpchar])))
);


ALTER TABLE public.movimientos_caja OWNER TO postgres;

--
-- Name: movimientos_caja_movimiento_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.movimientos_caja_movimiento_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.movimientos_caja_movimiento_id_seq OWNER TO postgres;

--
-- Name: movimientos_caja_movimiento_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.movimientos_caja_movimiento_id_seq OWNED BY public.movimientos_caja.movimiento_id;


--
-- Name: productos; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.productos (
    pro_cod integer NOT NULL,
    codigo_barra character varying(50) NOT NULL,
    descripcion character varying(200) NOT NULL,
    precio integer NOT NULL,
    activo character(1) DEFAULT 'S'::bpchar,
    fecha_creacion timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    codigo character varying(20),
    tasa_iva character varying(2) DEFAULT '10'::character varying NOT NULL,
    CONSTRAINT productos_activo_check CHECK ((activo = ANY (ARRAY['S'::bpchar, 'N'::bpchar]))),
    CONSTRAINT productos_precio_check CHECK ((precio >= 0)),
    CONSTRAINT productos_tasa_iva_ck CHECK (((tasa_iva)::text = ANY ((ARRAY['E'::character varying, '5'::character varying, '10'::character varying])::text[])))
);


ALTER TABLE public.productos OWNER TO postgres;

--
-- Name: productos_pro_cod_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

ALTER TABLE public.productos ALTER COLUMN pro_cod ADD GENERATED BY DEFAULT AS IDENTITY (
    SEQUENCE NAME public.productos_pro_cod_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: stock; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.stock (
    stock_id bigint NOT NULL,
    pro_cod integer NOT NULL,
    cantidad numeric(12,3) DEFAULT 0 NOT NULL,
    stock_minimo numeric(12,3) DEFAULT 0 NOT NULL,
    fecha_actualizacion timestamp without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    CONSTRAINT stock_cantidad_ck CHECK ((cantidad >= (0)::numeric)),
    CONSTRAINT stock_minimo_ck CHECK ((stock_minimo >= (0)::numeric))
);


ALTER TABLE public.stock OWNER TO postgres;

--
-- Name: stock_movimientos; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.stock_movimientos (
    mov_id bigint NOT NULL,
    pro_cod integer NOT NULL,
    tipo character varying(10) NOT NULL,
    cantidad numeric(12,3) NOT NULL,
    stock_resultante numeric(12,3) NOT NULL,
    observacion character varying(255) DEFAULT NULL::character varying,
    usuario_id integer,
    fecha_movimiento timestamp without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL
);


ALTER TABLE public.stock_movimientos OWNER TO postgres;

--
-- Name: stock_movimientos_mov_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

ALTER TABLE public.stock_movimientos ALTER COLUMN mov_id ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME public.stock_movimientos_mov_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: stock_stock_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.stock_stock_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.stock_stock_id_seq OWNER TO postgres;

--
-- Name: stock_stock_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.stock_stock_id_seq OWNED BY public.stock.stock_id;


--
-- Name: usuarios; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.usuarios (
    id_usuario integer NOT NULL,
    usuario character varying(50) NOT NULL,
    contrasena text NOT NULL,
    nombre_completo character varying(100),
    email character varying(100),
    estado character(1) DEFAULT 'A'::bpchar,
    fecha_creacion timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE public.usuarios OWNER TO postgres;

--
-- Name: usuarios_id_usuario_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.usuarios_id_usuario_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.usuarios_id_usuario_seq OWNER TO postgres;

--
-- Name: usuarios_id_usuario_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.usuarios_id_usuario_seq OWNED BY public.usuarios.id_usuario;


--
-- Name: venta_detalle; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.venta_detalle (
    venta_detalle_id bigint NOT NULL,
    venta_id bigint NOT NULL,
    pro_cod integer NOT NULL,
    cantidad numeric(12,3) NOT NULL,
    precio_unitario integer NOT NULL,
    subtotal integer NOT NULL,
    CONSTRAINT venta_detalle_cantidad_ck CHECK ((cantidad > (0)::numeric)),
    CONSTRAINT venta_detalle_precio_ck CHECK ((precio_unitario >= 0)),
    CONSTRAINT venta_detalle_subtotal_ck CHECK ((subtotal >= 0))
);


ALTER TABLE public.venta_detalle OWNER TO postgres;

--
-- Name: venta_detalle_venta_detalle_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.venta_detalle_venta_detalle_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.venta_detalle_venta_detalle_id_seq OWNER TO postgres;

--
-- Name: venta_detalle_venta_detalle_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.venta_detalle_venta_detalle_id_seq OWNED BY public.venta_detalle.venta_detalle_id;


--
-- Name: venta_pagos; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.venta_pagos (
    venta_pago_id bigint NOT NULL,
    venta_id bigint NOT NULL,
    forma_pago character(1) NOT NULL,
    monto integer NOT NULL,
    CONSTRAINT venta_pagos_forma_pago_ck CHECK ((forma_pago = ANY (ARRAY['E'::bpchar, 'T'::bpchar]))),
    CONSTRAINT venta_pagos_monto_ck CHECK ((monto > 0))
);


ALTER TABLE public.venta_pagos OWNER TO postgres;

--
-- Name: venta_pagos_venta_pago_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.venta_pagos_venta_pago_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.venta_pagos_venta_pago_id_seq OWNER TO postgres;

--
-- Name: venta_pagos_venta_pago_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.venta_pagos_venta_pago_id_seq OWNED BY public.venta_pagos.venta_pago_id;


--
-- Name: ventas; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.ventas (
    venta_id bigint NOT NULL,
    caja_id bigint NOT NULL,
    usuario_id integer NOT NULL,
    fecha_venta timestamp without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    total integer DEFAULT 0 NOT NULL,
    estado character(1) DEFAULT 'P'::bpchar NOT NULL,
    observacion character varying(500),
    CONSTRAINT ventas_estado_ck CHECK ((estado = ANY (ARRAY['P'::bpchar, 'A'::bpchar]))),
    CONSTRAINT ventas_total_ck CHECK ((total >= 0))
);


ALTER TABLE public.ventas OWNER TO postgres;

--
-- Name: ventas_venta_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.ventas_venta_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.ventas_venta_id_seq OWNER TO postgres;

--
-- Name: ventas_venta_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.ventas_venta_id_seq OWNED BY public.ventas.venta_id;


--
-- Name: cajas caja_id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.cajas ALTER COLUMN caja_id SET DEFAULT nextval('public.cajas_caja_id_seq'::regclass);


--
-- Name: factura_detalle factura_detalle_id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.factura_detalle ALTER COLUMN factura_detalle_id SET DEFAULT nextval('public.factura_detalle_factura_detalle_id_seq'::regclass);


--
-- Name: facturacion_config config_id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.facturacion_config ALTER COLUMN config_id SET DEFAULT nextval('public.facturacion_config_config_id_seq'::regclass);


--
-- Name: facturas factura_id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.facturas ALTER COLUMN factura_id SET DEFAULT nextval('public.facturas_factura_id_seq'::regclass);


--
-- Name: movimientos_caja movimiento_id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.movimientos_caja ALTER COLUMN movimiento_id SET DEFAULT nextval('public.movimientos_caja_movimiento_id_seq'::regclass);


--
-- Name: stock stock_id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.stock ALTER COLUMN stock_id SET DEFAULT nextval('public.stock_stock_id_seq'::regclass);


--
-- Name: usuarios id_usuario; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.usuarios ALTER COLUMN id_usuario SET DEFAULT nextval('public.usuarios_id_usuario_seq'::regclass);


--
-- Name: venta_detalle venta_detalle_id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.venta_detalle ALTER COLUMN venta_detalle_id SET DEFAULT nextval('public.venta_detalle_venta_detalle_id_seq'::regclass);


--
-- Name: venta_pagos venta_pago_id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.venta_pagos ALTER COLUMN venta_pago_id SET DEFAULT nextval('public.venta_pagos_venta_pago_id_seq'::regclass);


--
-- Name: ventas venta_id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.ventas ALTER COLUMN venta_id SET DEFAULT nextval('public.ventas_venta_id_seq'::regclass);


--
-- Data for Name: cajas; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.cajas (caja_id, usuario_apertura_id, fecha_apertura, monto_inicial, fecha_cierre, usuario_cierre_id, monto_cierre, estado, observacion, monto_esperado, diferencia) FROM stdin;
1	1	2026-08-17 16:31:05.066184	500000	2026-08-17 16:35:18.883051	1	650000	C	prueba	\N	\N
2	1	2026-08-17 17:05:47.452288	650000	2026-09-03 11:10:29.767598	1	851000	C	PRUEBA	\N	\N
3	1	2026-09-03 11:11:04.67878	500000	2026-09-03 12:43:31.666036	1	525000	C	prueba	\N	\N
4	1	2026-09-03 12:43:41.759752	50000	2026-09-03 12:43:47.917538	1	40000	C	\N	\N	\N
5	1	2026-09-03 12:48:36.387605	60000	2026-09-03 15:05:33.077875	1	80000	C	prueba	\N	\N
6	1	2026-09-03 15:06:15.793032	50000	\N	\N	\N	A	\N	\N	\N
\.


--
-- Data for Name: factura_detalle; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.factura_detalle (factura_detalle_id, factura_id, pro_cod, descripcion, cantidad, precio_unitario, exenta, gravada_5, gravada_10, subtotal) FROM stdin;
1	1	1	YERBA	1.00	5000	0	0	5000	5000
2	1	2	JABON COCO	1.00	6000	6000	0	0	6000
3	1	5	prueba iva	1.00	6000	0	6000	0	6000
4	2	1	YERBA	1.00	5000	0	0	5000	5000
5	3	1	YERBA	1.00	5000	0	0	5000	5000
6	4	1	YERBA	1.00	5000	0	0	5000	5000
7	5	1	YERBA	1.00	5000	0	0	5000	5000
8	6	1	YERBA	1.00	5000	0	0	5000	5000
9	7	1	YERBA	1.00	5000	0	0	5000	5000
\.


--
-- Data for Name: facturacion_config; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.facturacion_config (config_id, nombre_negocio, actividad, propietario, ruc, direccion, telefono, ciudad, timbrado, fecha_inicio_vigencia, fecha_fin_vigencia, establecimiento, punto_expedicion, ultimo_numero_factura) FROM stdin;
1	AUTOSERVICES R.&L.	VERDULERIA - FRUTERIA - COMERCIO - RAMOS GENERALES - SERVICIOS PERSONALES	Lilian Rocio Britez Gamarra	6169646-3	San Juan c/ Par. Oeste San Francisco de Asis	0985 228 007	Capiata - Paraguay	17949226	2026-09-03	2027-09-03	001	002	108
\.


--
-- Data for Name: facturas; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.facturas (factura_id, venta_id, fecha_emision, numero_factura, establecimiento, punto_expedicion, timbrado, cliente_nombre, cliente_documento, cliente_direccion, cliente_telefono, condicion_venta, total, total_exenta, total_iva_5, total_iva_10, total_iva, estado) FROM stdin;
1	19	2026-08-25 17:00:30.510498	1	001	002	17949226	SOSA FERNANDEZ, LUCRECIA	2210328-7	\N	\N	C	17000	6000	286	455	741	A
2	20	2026-09-03 11:12:00.452758	100	001	002	17949226	RUIZ BARRIOS, WERLY MARCIAL	4001158-5	\N	\N	C	5000	0	0	455	455	A
3	24	2026-09-03 12:42:34.932249	102	001	002	17949226	SOUBERLICH FERNANDEZ, ERIKA JEANINNE	5632584-3	\N	\N	C	5000	0	0	455	455	A
4	26	2026-09-03 13:33:41.248738	103	001	002	17949226	SOSA FERNANDEZ, LUCRECIA	2210328-7	\N	\N	C	5000	0	0	455	455	A
5	28	2026-09-03 14:05:41.918483	104	001	002	17949226	SOSA FERNANDEZ, LUCRECIA	2210328-7	\N	\N	C	5000	0	0	455	455	A
6	29	2026-09-03 15:25:22.411039	107	001	002	17949226	FRETES RIQUELME, EDGAR GABRIEL	4943194-3	\N	\N	C	5000	0	0	455	455	A
7	27	2026-09-03 15:33:03.345251	108	001	002	17949226	SOSA FERNANDEZ, LUCRECIA	2210328-7	\N	\N	C	5000	0	0	455	455	A
\.


--
-- Data for Name: movimientos_caja; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.movimientos_caja (movimiento_id, caja_id, usuario_id, venta_id, fecha_movimiento, tipo, forma_pago, monto, descripcion) FROM stdin;
4	2	1	10	2026-08-18 10:19:50.009317	I	E	28000	Venta en efectivo
5	2	1	11	2026-08-18 10:27:44.374952	I	E	22000	Venta en efectivo
6	2	1	12	2026-08-18 11:04:37.040293	I	E	38000	Venta en efectivo
7	2	1	13	2026-08-18 12:16:26.136268	I	E	28000	Venta en efectivo
8	2	1	14	2026-08-25 12:30:24.700922	I	E	28000	Venta en efectivo
9	2	1	15	2026-08-25 13:44:21.971732	I	E	23000	Venta en efectivo
10	2	1	18	2026-08-25 14:33:33.246618	I	E	17000	Venta en efectivo
11	2	1	19	2026-08-25 15:14:45.069617	I	E	17000	Venta en efectivo
12	3	1	20	2026-09-03 11:11:31.818975	I	E	5000	Venta en efectivo
13	3	1	21	2026-09-03 11:14:07.655818	I	E	5000	Venta en efectivo
14	3	1	22	2026-09-03 11:42:55.403594	I	E	5000	Venta en efectivo
15	3	1	23	2026-09-03 12:33:01.960556	I	E	5000	Venta en efectivo
16	3	1	24	2026-09-03 12:41:38.465961	I	E	5000	Venta en efectivo
17	5	1	25	2026-09-03 13:32:15.462819	I	E	5000	Venta en efectivo
18	5	1	26	2026-09-03 13:33:22.239363	I	E	5000	Venta en efectivo
19	5	1	27	2026-09-03 13:50:16.509763	I	E	5000	Venta en efectivo
20	5	1	28	2026-09-03 14:05:13.270962	I	E	5000	Venta en efectivo
21	6	1	29	2026-09-03 15:23:15.756065	I	E	5000	Venta en efectivo
\.


--
-- Data for Name: productos; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.productos (pro_cod, codigo_barra, descripcion, precio, activo, fecha_creacion, codigo, tasa_iva) FROM stdin;
4	123456	COLGATE	9000	S	2026-08-17 09:19:39.722911	4	10
3	15	SHAMPO	8000	S	2026-08-14 17:35:04.750821	3	10
1	123	YERBA	5000	S	2026-08-14 17:31:43.246945	1	10
5	123456789	prueba iva	6000	S	2026-08-25 14:17:15.462905	12	5
2	1564	JABON COCO	6000	S	2026-08-14 17:33:22.655179	2	E
6	1587	prueba	5000	S	2026-09-03 10:40:32.398946		10
7	163	werly	9000	S	2026-09-03 12:04:01.91899		10
8	845	prueba 1 	5000	S	2026-09-03 12:05:21.968852		10
9	794	prueba 3	5000	S	2026-09-03 12:05:58.251473	2	10
10	879	prueba 6	6000	S	2026-09-03 12:06:39.840318	6	10
11	15454	prueba 4	8000	S	2026-09-03 12:06:59.978112	123	10
12	156146	prueba 4	4000	S	2026-09-03 12:07:44.852775	4	10
13	1454	prueb a	6000	S	2026-09-03 12:08:30.69972	1	10
14	485748	prueba	6000	S	2026-09-03 12:08:50.045341	14	10
15	1545	prueba 	6000	S	2026-09-03 12:09:25.568615	185	10
16	4874874	prueba 	6000	N	2026-09-03 12:09:50.685105	1	10
\.


--
-- Data for Name: stock; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.stock (stock_id, pro_cod, cantidad, stock_minimo, fecha_actualizacion) FROM stdin;
4	4	27.000	30.000	2026-08-25 13:44:21.971732
3	3	22.000	25.000	2026-08-25 13:44:21.971732
5	5	18.000	20.000	2026-08-25 15:14:45.069617
2	2	15.000	20.000	2026-08-25 15:14:45.069617
6	6	0.000	0.000	2026-09-03 11:32:11.122855
8	7	10.000	20.000	2026-09-03 12:04:01.91899
9	8	20.000	20.000	2026-09-03 12:05:21.968852
10	9	20.000	60.000	2026-09-03 12:05:58.251473
11	10	20.000	20.000	2026-09-03 12:06:39.840318
12	11	10.000	10.000	2026-09-03 12:06:59.978112
13	12	11.000	11.000	2026-09-03 12:07:44.852775
14	13	10.000	10.000	2026-09-03 12:08:30.69972
15	14	50.000	50.000	2026-09-03 12:08:50.045341
16	15	6.000	20.000	2026-09-03 12:09:25.568615
17	16	15.000	10.000	2026-09-03 12:29:46.216065
1	1	14.000	20.000	2026-09-03 16:57:45.099662
\.


--
-- Data for Name: stock_movimientos; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.stock_movimientos (mov_id, pro_cod, tipo, cantidad, stock_resultante, observacion, usuario_id, fecha_movimiento) FROM stdin;
4	1	salida	3.000	11.000	prueba	1	2026-09-03 12:29:06.034697
5	16	entrada	5.000	15.000	\N	1	2026-09-03 12:29:46.216065
6	1	entrada	5.000	16.000	\N	1	2026-09-03 12:31:08.190474
7	1	entrada	4.000	20.000	\N	1	2026-09-03 12:31:24.152115
8	1	entrada	1.000	21.000	\N	1	2026-09-03 12:31:41.182812
9	1	salida	1.000	20.000	Venta	1	2026-09-03 12:33:01.960556
10	1	salida	1.000	19.000	Venta	1	2026-09-03 12:41:38.465961
11	1	salida	1.000	18.000	Venta	1	2026-09-03 13:32:15.462819
12	1	salida	1.000	17.000	Venta	1	2026-09-03 13:33:22.239363
13	1	salida	1.000	16.000	Venta	1	2026-09-03 13:50:16.509763
14	1	salida	1.000	15.000	Venta	1	2026-09-03 14:05:13.270962
15	1	salida	1.000	14.000	Venta	1	2026-09-03 15:23:15.756065
\.


--
-- Data for Name: usuarios; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.usuarios (id_usuario, usuario, contrasena, nombre_completo, email, estado, fecha_creacion) FROM stdin;
1	nico	$2y$10$9D3S1XwMZmtto0hN8SY1Bufbl4X2J2ot27nYogpfy7lVg5Npc8VXC	nicolas cubilla	nicolascubillasosa@gamil.com	A	2026-08-14 17:20:35.097028
\.


--
-- Data for Name: venta_detalle; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.venta_detalle (venta_detalle_id, venta_id, pro_cod, cantidad, precio_unitario, subtotal) FROM stdin;
10	10	1	1.000	5000	5000
11	10	2	1.000	6000	6000
12	10	3	1.000	8000	8000
13	10	4	1.000	9000	9000
14	11	1	1.000	5000	5000
15	11	4	1.000	9000	9000
16	11	3	1.000	8000	8000
17	12	1	3.000	5000	15000
18	12	4	1.000	9000	9000
19	12	3	1.000	8000	8000
20	12	2	1.000	6000	6000
21	13	1	1.000	5000	5000
22	13	2	1.000	6000	6000
23	13	3	1.000	8000	8000
24	13	4	1.000	9000	9000
25	14	4	1.000	9000	9000
26	14	3	1.000	8000	8000
27	14	2	1.000	6000	6000
28	14	1	1.000	5000	5000
29	15	4	1.000	9000	9000
30	15	3	1.000	8000	8000
31	15	2	1.000	6000	6000
34	18	2	1.000	6000	6000
35	18	5	1.000	6000	6000
36	18	1	1.000	5000	5000
37	19	1	1.000	5000	5000
38	19	5	1.000	6000	6000
39	19	2	1.000	6000	6000
40	20	1	1.000	5000	5000
41	21	1	1.000	5000	5000
42	22	1	1.000	5000	5000
43	23	1	1.000	5000	5000
44	24	1	1.000	5000	5000
45	25	1	1.000	5000	5000
46	26	1	1.000	5000	5000
47	27	1	1.000	5000	5000
48	28	1	1.000	5000	5000
49	29	1	1.000	5000	5000
\.


--
-- Data for Name: venta_pagos; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.venta_pagos (venta_pago_id, venta_id, forma_pago, monto) FROM stdin;
4	10	E	28000
5	11	E	22000
6	12	E	38000
7	13	E	30000
8	14	E	28000
9	15	E	23000
10	18	E	17000
11	19	E	17000
12	20	E	5000
13	21	E	5000
14	22	E	5000
15	23	E	5000
16	24	E	5000
17	25	E	5000
18	26	E	5000
19	27	E	5000
20	28	E	5000
21	29	E	5000
\.


--
-- Data for Name: ventas; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.ventas (venta_id, caja_id, usuario_id, fecha_venta, total, estado, observacion) FROM stdin;
10	2	1	2026-08-18 10:19:50.009317	28000	P	\N
11	2	1	2026-08-18 10:27:44.374952	22000	P	\N
12	2	1	2026-08-18 11:04:37.040293	38000	P	\N
13	2	1	2026-08-18 12:16:26.136268	28000	P	\N
14	2	1	2026-08-25 12:30:24.700922	28000	P	\N
15	2	1	2026-08-25 13:44:21.971732	23000	P	\N
18	2	1	2026-08-25 14:33:33.246618	17000	P	\N
19	2	1	2026-08-25 15:14:45.069617	17000	P	\N
20	3	1	2026-09-03 11:11:31.818975	5000	P	\N
21	3	1	2026-09-03 11:14:07.655818	5000	P	\N
22	3	1	2026-09-03 11:42:55.403594	5000	P	\N
23	3	1	2026-09-03 12:33:01.960556	5000	P	\N
24	3	1	2026-09-03 12:41:38.465961	5000	P	\N
26	5	1	2026-09-03 13:33:22.239363	5000	P	\N
27	5	1	2026-09-03 13:50:16.509763	5000	P	\N
28	5	1	2026-09-03 14:05:13.270962	5000	P	\N
29	6	1	2026-09-03 15:23:15.756065	5000	P	\N
25	5	1	2026-09-03 13:32:15.462819	5000	P	\N
\.


--
-- Name: cajas_caja_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.cajas_caja_id_seq', 6, true);


--
-- Name: factura_detalle_factura_detalle_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.factura_detalle_factura_detalle_id_seq', 9, true);


--
-- Name: facturacion_config_config_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.facturacion_config_config_id_seq', 1, true);


--
-- Name: facturas_factura_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.facturas_factura_id_seq', 7, true);


--
-- Name: movimientos_caja_movimiento_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.movimientos_caja_movimiento_id_seq', 22, true);


--
-- Name: productos_pro_cod_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.productos_pro_cod_seq', 16, true);


--
-- Name: stock_movimientos_mov_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.stock_movimientos_mov_id_seq', 16, true);


--
-- Name: stock_stock_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.stock_stock_id_seq', 22, true);


--
-- Name: usuarios_id_usuario_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.usuarios_id_usuario_seq', 1, true);


--
-- Name: venta_detalle_venta_detalle_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.venta_detalle_venta_detalle_id_seq', 49, true);


--
-- Name: venta_pagos_venta_pago_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.venta_pagos_venta_pago_id_seq', 21, true);


--
-- Name: ventas_venta_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.ventas_venta_id_seq', 29, true);


--
-- Name: cajas cajas_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.cajas
    ADD CONSTRAINT cajas_pkey PRIMARY KEY (caja_id);


--
-- Name: factura_detalle factura_detalle_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.factura_detalle
    ADD CONSTRAINT factura_detalle_pkey PRIMARY KEY (factura_detalle_id);


--
-- Name: facturacion_config facturacion_config_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.facturacion_config
    ADD CONSTRAINT facturacion_config_pkey PRIMARY KEY (config_id);


--
-- Name: facturas facturas_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.facturas
    ADD CONSTRAINT facturas_pkey PRIMARY KEY (factura_id);


--
-- Name: movimientos_caja movimientos_caja_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.movimientos_caja
    ADD CONSTRAINT movimientos_caja_pkey PRIMARY KEY (movimiento_id);


--
-- Name: productos productos_codigo_barra_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.productos
    ADD CONSTRAINT productos_codigo_barra_key UNIQUE (codigo_barra);


--
-- Name: productos productos_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.productos
    ADD CONSTRAINT productos_pkey PRIMARY KEY (pro_cod);


--
-- Name: stock_movimientos stock_movimientos_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.stock_movimientos
    ADD CONSTRAINT stock_movimientos_pkey PRIMARY KEY (mov_id);


--
-- Name: stock stock_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.stock
    ADD CONSTRAINT stock_pkey PRIMARY KEY (stock_id);


--
-- Name: stock stock_pro_cod_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.stock
    ADD CONSTRAINT stock_pro_cod_key UNIQUE (pro_cod);


--
-- Name: usuarios usuarios_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.usuarios
    ADD CONSTRAINT usuarios_pkey PRIMARY KEY (id_usuario);


--
-- Name: usuarios usuarios_usuario_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.usuarios
    ADD CONSTRAINT usuarios_usuario_key UNIQUE (usuario);


--
-- Name: venta_detalle venta_detalle_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.venta_detalle
    ADD CONSTRAINT venta_detalle_pkey PRIMARY KEY (venta_detalle_id);


--
-- Name: venta_pagos venta_pagos_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.venta_pagos
    ADD CONSTRAINT venta_pagos_pkey PRIMARY KEY (venta_pago_id);


--
-- Name: ventas ventas_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.ventas
    ADD CONSTRAINT ventas_pkey PRIMARY KEY (venta_id);


--
-- Name: idx_cajas_estado; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_cajas_estado ON public.cajas USING btree (estado);


--
-- Name: idx_cajas_usuario_abierta; Type: INDEX; Schema: public; Owner: postgres
--

CREATE UNIQUE INDEX idx_cajas_usuario_abierta ON public.cajas USING btree (usuario_apertura_id) WHERE (estado = 'A'::bpchar);


--
-- Name: idx_cajas_usuario_apertura; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_cajas_usuario_apertura ON public.cajas USING btree (usuario_apertura_id);


--
-- Name: idx_cajas_usuario_cierre; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_cajas_usuario_cierre ON public.cajas USING btree (usuario_cierre_id);


--
-- Name: idx_movimientos_caja; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_movimientos_caja ON public.movimientos_caja USING btree (caja_id);


--
-- Name: idx_movimientos_fecha; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_movimientos_fecha ON public.movimientos_caja USING btree (fecha_movimiento);


--
-- Name: idx_movimientos_usuario; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_movimientos_usuario ON public.movimientos_caja USING btree (usuario_id);


--
-- Name: idx_movimientos_venta; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_movimientos_venta ON public.movimientos_caja USING btree (venta_id);


--
-- Name: idx_venta_detalle_producto; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_venta_detalle_producto ON public.venta_detalle USING btree (pro_cod);


--
-- Name: idx_venta_detalle_venta; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_venta_detalle_venta ON public.venta_detalle USING btree (venta_id);


--
-- Name: idx_venta_pagos_venta; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_venta_pagos_venta ON public.venta_pagos USING btree (venta_id);


--
-- Name: idx_ventas_caja; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_ventas_caja ON public.ventas USING btree (caja_id);


--
-- Name: idx_ventas_estado; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_ventas_estado ON public.ventas USING btree (estado);


--
-- Name: idx_ventas_fecha; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_ventas_fecha ON public.ventas USING btree (fecha_venta);


--
-- Name: idx_ventas_usuario; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_ventas_usuario ON public.ventas USING btree (usuario_id);


--
-- Name: cajas fk_cajas_usuario_apertura; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.cajas
    ADD CONSTRAINT fk_cajas_usuario_apertura FOREIGN KEY (usuario_apertura_id) REFERENCES public.usuarios(id_usuario);


--
-- Name: cajas fk_cajas_usuario_cierre; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.cajas
    ADD CONSTRAINT fk_cajas_usuario_cierre FOREIGN KEY (usuario_cierre_id) REFERENCES public.usuarios(id_usuario);


--
-- Name: factura_detalle fk_factura_detalle_factura; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.factura_detalle
    ADD CONSTRAINT fk_factura_detalle_factura FOREIGN KEY (factura_id) REFERENCES public.facturas(factura_id);


--
-- Name: facturas fk_facturas_venta; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.facturas
    ADD CONSTRAINT fk_facturas_venta FOREIGN KEY (venta_id) REFERENCES public.ventas(venta_id);


--
-- Name: movimientos_caja fk_movimientos_caja; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.movimientos_caja
    ADD CONSTRAINT fk_movimientos_caja FOREIGN KEY (caja_id) REFERENCES public.cajas(caja_id);


--
-- Name: movimientos_caja fk_movimientos_usuario; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.movimientos_caja
    ADD CONSTRAINT fk_movimientos_usuario FOREIGN KEY (usuario_id) REFERENCES public.usuarios(id_usuario);


--
-- Name: movimientos_caja fk_movimientos_venta; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.movimientos_caja
    ADD CONSTRAINT fk_movimientos_venta FOREIGN KEY (venta_id) REFERENCES public.ventas(venta_id);


--
-- Name: stock_movimientos fk_sm_producto; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.stock_movimientos
    ADD CONSTRAINT fk_sm_producto FOREIGN KEY (pro_cod) REFERENCES public.productos(pro_cod);


--
-- Name: stock_movimientos fk_sm_usuario; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.stock_movimientos
    ADD CONSTRAINT fk_sm_usuario FOREIGN KEY (usuario_id) REFERENCES public.usuarios(id_usuario);


--
-- Name: stock fk_stock_producto; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.stock
    ADD CONSTRAINT fk_stock_producto FOREIGN KEY (pro_cod) REFERENCES public.productos(pro_cod);


--
-- Name: venta_detalle fk_venta_detalle_producto; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.venta_detalle
    ADD CONSTRAINT fk_venta_detalle_producto FOREIGN KEY (pro_cod) REFERENCES public.productos(pro_cod);


--
-- Name: venta_detalle fk_venta_detalle_venta; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.venta_detalle
    ADD CONSTRAINT fk_venta_detalle_venta FOREIGN KEY (venta_id) REFERENCES public.ventas(venta_id);


--
-- Name: venta_pagos fk_venta_pagos_venta; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.venta_pagos
    ADD CONSTRAINT fk_venta_pagos_venta FOREIGN KEY (venta_id) REFERENCES public.ventas(venta_id);


--
-- Name: ventas fk_ventas_caja; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.ventas
    ADD CONSTRAINT fk_ventas_caja FOREIGN KEY (caja_id) REFERENCES public.cajas(caja_id);


--
-- Name: ventas fk_ventas_usuario; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.ventas
    ADD CONSTRAINT fk_ventas_usuario FOREIGN KEY (usuario_id) REFERENCES public.usuarios(id_usuario);


--
-- PostgreSQL database dump complete
--

\unrestrict sOUVjDh0tZrKOC5ErNxopZ2JItLbUshavrtodP5xgmF96yq0anbf8VPVByM37b9

