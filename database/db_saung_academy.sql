--
-- PostgreSQL database dump
--

\restrict brkp9EmPfKlxgvPRSWf0vYHOS1fPuBz6Gr602v8eJhhWHZA0sq1Df06crxlOjqn

-- Dumped from database version 18.7
-- Dumped by pg_dump version 18.7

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

SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- Name: attendances; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.attendances (
    id bigint NOT NULL,
    student_id bigint NOT NULL,
    class_session_id bigint NOT NULL,
    id_card_id bigint,
    check_in_at timestamp(0) without time zone,
    check_out_at timestamp(0) without time zone,
    scan_method character varying(255) DEFAULT 'manual'::character varying NOT NULL,
    status character varying(255) DEFAULT 'present'::character varying NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone
);


--
-- Name: attendances_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.attendances_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: attendances_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.attendances_id_seq OWNED BY public.attendances.id;


--
-- Name: cache; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.cache (
    key character varying(255) NOT NULL,
    value text NOT NULL,
    expiration bigint NOT NULL
);


--
-- Name: cache_locks; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.cache_locks (
    key character varying(255) NOT NULL,
    owner character varying(255) NOT NULL,
    expiration bigint NOT NULL
);


--
-- Name: class_sessions; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.class_sessions (
    id bigint NOT NULL,
    course_id bigint NOT NULL,
    mentor_id bigint NOT NULL,
    session_date date NOT NULL,
    start_time time(0) without time zone NOT NULL,
    end_time time(0) without time zone NOT NULL,
    topic character varying(255),
    status character varying(255) DEFAULT 'scheduled'::character varying NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone
);


--
-- Name: class_sessions_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.class_sessions_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: class_sessions_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.class_sessions_id_seq OWNED BY public.class_sessions.id;


--
-- Name: courses; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.courses (
    id bigint NOT NULL,
    subject_id bigint NOT NULL,
    mentor_id bigint NOT NULL,
    name character varying(255) NOT NULL,
    education_level character varying(255) NOT NULL,
    price numeric(10,2) DEFAULT '50000'::numeric NOT NULL,
    total_sessions integer DEFAULT 12 NOT NULL,
    schedule_info character varying(255),
    is_active boolean DEFAULT true NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone
);


--
-- Name: courses_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.courses_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: courses_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.courses_id_seq OWNED BY public.courses.id;


--
-- Name: enrollments; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.enrollments (
    id bigint NOT NULL,
    student_id bigint NOT NULL,
    course_id bigint NOT NULL,
    enrolled_at timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    status character varying(255) DEFAULT 'active'::character varying NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone
);


--
-- Name: enrollments_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.enrollments_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: enrollments_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.enrollments_id_seq OWNED BY public.enrollments.id;


--
-- Name: failed_jobs; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.failed_jobs (
    id bigint NOT NULL,
    uuid character varying(255) NOT NULL,
    connection character varying(255) NOT NULL,
    queue character varying(255) NOT NULL,
    payload text NOT NULL,
    exception text NOT NULL,
    failed_at timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL
);


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.failed_jobs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.failed_jobs_id_seq OWNED BY public.failed_jobs.id;


--
-- Name: guardians; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.guardians (
    id bigint NOT NULL,
    user_id bigint,
    full_name character varying(255) NOT NULL,
    phone character varying(255) NOT NULL,
    relationship character varying(255) NOT NULL,
    notification_token character varying(255),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone
);


--
-- Name: guardians_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.guardians_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: guardians_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.guardians_id_seq OWNED BY public.guardians.id;


--
-- Name: id_cards; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.id_cards (
    id bigint NOT NULL,
    student_id bigint NOT NULL,
    qr_code uuid NOT NULL,
    status character varying(255) DEFAULT 'active'::character varying NOT NULL,
    issued_at timestamp(0) without time zone NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone
);


--
-- Name: id_cards_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.id_cards_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: id_cards_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.id_cards_id_seq OWNED BY public.id_cards.id;


--
-- Name: job_batches; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.job_batches (
    id character varying(255) NOT NULL,
    name character varying(255) NOT NULL,
    total_jobs integer NOT NULL,
    pending_jobs integer NOT NULL,
    failed_jobs integer NOT NULL,
    failed_job_ids text NOT NULL,
    options text,
    cancelled_at integer,
    created_at integer NOT NULL,
    finished_at integer
);


--
-- Name: jobs; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.jobs (
    id bigint NOT NULL,
    queue character varying(255) NOT NULL,
    payload text NOT NULL,
    attempts smallint NOT NULL,
    reserved_at integer,
    available_at integer NOT NULL,
    created_at integer NOT NULL
);


--
-- Name: jobs_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.jobs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.jobs_id_seq OWNED BY public.jobs.id;


--
-- Name: mentor_payrolls; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.mentor_payrolls (
    id bigint NOT NULL,
    slip_code character varying(255) NOT NULL,
    mentor_id bigint NOT NULL,
    period_label character varying(255) NOT NULL,
    total_sessions integer DEFAULT 0 NOT NULL,
    rate_per_session bigint DEFAULT '75000'::bigint NOT NULL,
    base_amount bigint DEFAULT '0'::bigint NOT NULL,
    bonus_amount bigint DEFAULT '0'::bigint NOT NULL,
    deduction_amount bigint DEFAULT '0'::bigint NOT NULL,
    net_amount bigint DEFAULT '0'::bigint NOT NULL,
    bank_name character varying(255),
    account_number character varying(255),
    account_holder character varying(255),
    status character varying(255) DEFAULT 'ready'::character varying NOT NULL,
    disbursed_at timestamp(0) without time zone,
    disbursement_reference character varying(255),
    disbursed_by bigint,
    notes text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: mentor_payrolls_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.mentor_payrolls_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: mentor_payrolls_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.mentor_payrolls_id_seq OWNED BY public.mentor_payrolls.id;


--
-- Name: mentors; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.mentors (
    id bigint NOT NULL,
    user_id bigint NOT NULL,
    full_name character varying(255) NOT NULL,
    specialty character varying(255) NOT NULL,
    phone character varying(255) NOT NULL,
    bio text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone,
    education character varying(255)
);


--
-- Name: mentors_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.mentors_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: mentors_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.mentors_id_seq OWNED BY public.mentors.id;


--
-- Name: migrations; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.migrations (
    id integer NOT NULL,
    migration character varying(255) NOT NULL,
    batch integer NOT NULL
);


--
-- Name: migrations_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.migrations_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: migrations_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.migrations_id_seq OWNED BY public.migrations.id;


--
-- Name: notifications; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.notifications (
    id bigint NOT NULL,
    guardian_id bigint NOT NULL,
    student_id bigint NOT NULL,
    class_session_id bigint,
    type character varying(255) DEFAULT 'info'::character varying NOT NULL,
    title character varying(255) NOT NULL,
    message text NOT NULL,
    is_read boolean DEFAULT false NOT NULL,
    sent_at timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone
);


--
-- Name: notifications_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.notifications_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: notifications_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.notifications_id_seq OWNED BY public.notifications.id;


--
-- Name: password_reset_tokens; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.password_reset_tokens (
    email character varying(255) NOT NULL,
    token character varying(255) NOT NULL,
    created_at timestamp(0) without time zone
);


--
-- Name: payments; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.payments (
    id bigint NOT NULL,
    invoice_code character varying(255) NOT NULL,
    enrollment_id bigint,
    student_id bigint NOT NULL,
    guardian_id bigint,
    course_id bigint NOT NULL,
    billing_period character varying(255) NOT NULL,
    sessions_count integer DEFAULT 4 NOT NULL,
    amount bigint NOT NULL,
    payment_method character varying(255),
    sender_name character varying(255),
    proof_reference character varying(255),
    proof_image character varying(255),
    status character varying(255) DEFAULT 'unpaid'::character varying NOT NULL,
    paid_at timestamp(0) without time zone,
    verified_by bigint,
    verified_at timestamp(0) without time zone,
    admin_note text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: payments_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.payments_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: payments_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.payments_id_seq OWNED BY public.payments.id;


--
-- Name: session_notes; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.session_notes (
    id bigint NOT NULL,
    class_session_id bigint NOT NULL,
    student_id bigint NOT NULL,
    mentor_id bigint NOT NULL,
    materi_dikuasai text NOT NULL,
    area_perbaikan text,
    skor_pemahaman integer NOT NULL,
    need_remedial boolean DEFAULT false NOT NULL,
    remedial_note text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone
);


--
-- Name: session_notes_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.session_notes_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: session_notes_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.session_notes_id_seq OWNED BY public.session_notes.id;


--
-- Name: sessions; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.sessions (
    id character varying(255) NOT NULL,
    user_id bigint,
    ip_address character varying(45),
    user_agent text,
    payload text NOT NULL,
    last_activity integer NOT NULL
);


--
-- Name: student_guardian; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.student_guardian (
    id bigint NOT NULL,
    student_id bigint NOT NULL,
    guardian_id bigint NOT NULL,
    is_primary boolean DEFAULT false NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: student_guardian_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.student_guardian_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: student_guardian_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.student_guardian_id_seq OWNED BY public.student_guardian.id;


--
-- Name: students; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.students (
    id bigint NOT NULL,
    nis character varying(255) NOT NULL,
    full_name character varying(255) NOT NULL,
    nickname character varying(255),
    education_level character varying(255) NOT NULL,
    grade character varying(255),
    status character varying(255) DEFAULT 'active'::character varying NOT NULL,
    photo character varying(255),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone,
    user_id bigint,
    school_name character varying(255)
);


--
-- Name: students_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.students_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: students_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.students_id_seq OWNED BY public.students.id;


--
-- Name: subjects; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.subjects (
    id bigint NOT NULL,
    name character varying(255) NOT NULL,
    description text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone
);


--
-- Name: subjects_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.subjects_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: subjects_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.subjects_id_seq OWNED BY public.subjects.id;


--
-- Name: users; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.users (
    id bigint NOT NULL,
    name character varying(255) NOT NULL,
    email character varying(255) NOT NULL,
    email_verified_at timestamp(0) without time zone,
    password character varying(255) NOT NULL,
    role character varying(255) DEFAULT 'parent'::character varying NOT NULL,
    phone character varying(255),
    avatar character varying(255),
    remember_token character varying(100),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone,
    CONSTRAINT users_role_check CHECK (((role)::text = ANY (ARRAY['admin'::text, 'mentor'::text, 'parent'::text, 'student'::text])))
);


--
-- Name: users_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.users_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: users_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.users_id_seq OWNED BY public.users.id;


--
-- Name: attendances id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.attendances ALTER COLUMN id SET DEFAULT nextval('public.attendances_id_seq'::regclass);


--
-- Name: class_sessions id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.class_sessions ALTER COLUMN id SET DEFAULT nextval('public.class_sessions_id_seq'::regclass);


--
-- Name: courses id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.courses ALTER COLUMN id SET DEFAULT nextval('public.courses_id_seq'::regclass);


--
-- Name: enrollments id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.enrollments ALTER COLUMN id SET DEFAULT nextval('public.enrollments_id_seq'::regclass);


--
-- Name: failed_jobs id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs ALTER COLUMN id SET DEFAULT nextval('public.failed_jobs_id_seq'::regclass);


--
-- Name: guardians id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.guardians ALTER COLUMN id SET DEFAULT nextval('public.guardians_id_seq'::regclass);


--
-- Name: id_cards id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.id_cards ALTER COLUMN id SET DEFAULT nextval('public.id_cards_id_seq'::regclass);


--
-- Name: jobs id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jobs ALTER COLUMN id SET DEFAULT nextval('public.jobs_id_seq'::regclass);


--
-- Name: mentor_payrolls id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.mentor_payrolls ALTER COLUMN id SET DEFAULT nextval('public.mentor_payrolls_id_seq'::regclass);


--
-- Name: mentors id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.mentors ALTER COLUMN id SET DEFAULT nextval('public.mentors_id_seq'::regclass);


--
-- Name: migrations id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.migrations ALTER COLUMN id SET DEFAULT nextval('public.migrations_id_seq'::regclass);


--
-- Name: notifications id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.notifications ALTER COLUMN id SET DEFAULT nextval('public.notifications_id_seq'::regclass);


--
-- Name: payments id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.payments ALTER COLUMN id SET DEFAULT nextval('public.payments_id_seq'::regclass);


--
-- Name: session_notes id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.session_notes ALTER COLUMN id SET DEFAULT nextval('public.session_notes_id_seq'::regclass);


--
-- Name: student_guardian id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.student_guardian ALTER COLUMN id SET DEFAULT nextval('public.student_guardian_id_seq'::regclass);


--
-- Name: students id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.students ALTER COLUMN id SET DEFAULT nextval('public.students_id_seq'::regclass);


--
-- Name: subjects id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.subjects ALTER COLUMN id SET DEFAULT nextval('public.subjects_id_seq'::regclass);


--
-- Name: users id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users ALTER COLUMN id SET DEFAULT nextval('public.users_id_seq'::regclass);


--
-- Data for Name: attendances; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.attendances (id, student_id, class_session_id, id_card_id, check_in_at, check_out_at, scan_method, status, created_at, updated_at, deleted_at) FROM stdin;
1	1	1	1	2026-11-29 08:55:00	2026-12-02 21:23:06	qr_camera	present	2026-11-29 21:16:38	2026-12-02 21:23:06	\N
\.


--
-- Data for Name: cache; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.cache (key, value, expiration) FROM stdin;
\.


--
-- Data for Name: cache_locks; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.cache_locks (key, owner, expiration) FROM stdin;
\.


--
-- Data for Name: class_sessions; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.class_sessions (id, course_id, mentor_id, session_date, start_time, end_time, topic, status, created_at, updated_at, deleted_at) FROM stdin;
2	2	1	2026-11-29	11:00:00	12:30:00	Daily Conversation - At the Restaurant	completed	2026-11-29 21:16:38	2026-11-29 21:57:56	\N
1	1	1	2026-11-29	09:00:00	10:30:00	Pecahan dan Desimal - Latihan Soal	completed	2026-11-29 21:16:38	2026-12-02 21:23:07	\N
3	3	2	2026-11-29	13:00:00	15:00:00	HTML & CSS Layouting - Flexbox	completed	2026-11-29 21:16:38	2026-12-02 21:23:07	\N
\.


--
-- Data for Name: courses; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.courses (id, subject_id, mentor_id, name, education_level, price, total_sessions, schedule_info, is_active, created_at, updated_at, deleted_at) FROM stdin;
2	2	1	English Conversation SMP	SMP	60000.00	12	Sabtu, 11:00 - 12:30 WIB	t	2026-11-29 21:16:38	2026-11-29 21:16:38	\N
3	3	2	Web Development SMK	SMA/SMK	75000.00	16	Sabtu, 13:00 - 15:00 WIB	t	2026-11-29 21:16:38	2026-11-29 21:16:38	\N
1	1	1	Matematika SD Kelas 5	SD	100000.00	12	Sabtu, 09:00 - 10:30 WIB	t	2026-11-29 21:16:38	2026-11-29 21:18:50	\N
4	3	1	coding	TK	50000.00	12	Selasa, 12:00 - 13:00	t	2026-11-29 21:19:49	2026-11-29 21:19:49	\N
\.


--
-- Data for Name: enrollments; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.enrollments (id, student_id, course_id, enrolled_at, status, created_at, updated_at, deleted_at) FROM stdin;
1	1	1	2026-09-29 21:16:38	active	2026-11-29 21:16:38	2026-11-29 21:16:38	\N
2	2	2	2026-09-29 21:16:38	active	2026-11-29 21:16:38	2026-11-29 21:16:38	\N
3	3	3	2026-10-29 21:16:38	active	2026-11-29 21:16:38	2026-11-29 21:16:38	\N
\.


--
-- Data for Name: failed_jobs; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.failed_jobs (id, uuid, connection, queue, payload, exception, failed_at) FROM stdin;
\.


--
-- Data for Name: guardians; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.guardians (id, user_id, full_name, phone, relationship, notification_token, created_at, updated_at, deleted_at) FROM stdin;
1	4	Hendra Wijaya	081400000001	Ayah	\N	2026-11-29 21:16:38	2026-11-29 21:16:38	\N
2	5	Rina Marlina	081400000002	Ibu	\N	2026-11-29 21:16:38	2026-11-29 21:16:38	\N
\.


--
-- Data for Name: id_cards; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.id_cards (id, student_id, qr_code, status, issued_at, created_at, updated_at, deleted_at) FROM stdin;
1	1	d9bdecb6-97bb-4cb6-b283-5da71cd3e05c	active	2026-08-29 21:16:38	2026-11-29 21:16:38	2026-11-29 21:16:38	\N
3	3	112a43d8-ccc3-4e38-a5f2-1e6954963e5c	active	2026-10-29 21:16:38	2026-11-29 21:16:38	2026-11-29 21:16:38	\N
2	2	a72f9864-1c2e-47d9-9618-6e2fb74ec7f5	lost	2026-09-29 21:16:38	2026-11-29 21:16:38	2026-11-29 22:00:55	\N
4	2	78bf8f23-8bab-4639-a41b-880b48e7feb3	active	2026-11-29 22:00:55	2026-11-29 22:00:55	2026-11-29 22:00:55	\N
\.


--
-- Data for Name: job_batches; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.job_batches (id, name, total_jobs, pending_jobs, failed_jobs, failed_job_ids, options, cancelled_at, created_at, finished_at) FROM stdin;
\.


--
-- Data for Name: jobs; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.jobs (id, queue, payload, attempts, reserved_at, available_at, created_at) FROM stdin;
\.


--
-- Data for Name: mentor_payrolls; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.mentor_payrolls (id, slip_code, mentor_id, period_label, total_sessions, rate_per_session, base_amount, bonus_amount, deduction_amount, net_amount, bank_name, account_number, account_holder, status, disbursed_at, disbursement_reference, disbursed_by, notes, created_at, updated_at) FROM stdin;
1	SLP-202610-0001	1	Oktober 2026	12	75000	900000	100000	0	1000000	Transfer Bank BCA	7310-4829-11	Budi Santoso, S.Pd.	disbursed	2026-11-20 17:56:39	PAYOUT-BCA-77412	1	\N	2026-11-30 17:56:39	2026-11-30 17:56:39
2	SLP-202611-0001	1	November 2026	8	75000	600000	50000	0	650000	Transfer Bank BCA	7310-4829-11	Budi Santoso, S.Pd.	ready	\N	\N	\N	\N	2026-11-30 17:56:39	2026-11-30 17:56:39
3	SLP-202611-0002	2	November 2026	8	75000	600000	50000	0	650000	Transfer Bank BCA	7310-4829-11	Siti Rahma, S.Kom.	ready	\N	\N	\N	\N	2026-11-30 17:56:39	2026-11-30 17:56:39
\.


--
-- Data for Name: mentors; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.mentors (id, user_id, full_name, specialty, phone, bio, created_at, updated_at, deleted_at, education) FROM stdin;
1	2	Budi Santoso, S.Pd.	Matematika & Logika	081300000001	Pengajar Matematika berpengalaman 10 tahun, spesialis olimpiade.	2026-11-29 21:16:38	2026-11-29 21:16:38	\N	\N
2	3	Siti Rahma, S.Kom.	Komputer & Coding	081300000002	Software Engineer dan pengajar coding untuk anak-anak dan remaja.	2026-11-29 21:16:38	2026-11-29 21:16:38	\N	\N
\.


--
-- Data for Name: migrations; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.migrations (id, migration, batch) FROM stdin;
1	0001_01_01_000000_create_users_table	1
2	0001_01_01_000001_create_cache_table	1
3	0001_01_01_000002_create_jobs_table	1
4	2026_11_29_100001_create_students_table	1
5	2026_11_29_100002_create_guardians_table	1
6	2026_11_29_100003_create_student_guardian_table	1
7	2026_11_29_100004_create_mentors_table	1
8	2026_11_29_100005_create_id_cards_table	1
9	2026_11_29_100006_create_subjects_table	1
10	2026_11_29_100007_create_courses_table	1
11	2026_11_29_100008_create_enrollments_table	1
12	2026_11_29_100009_create_class_sessions_table	1
13	2026_11_29_100010_create_attendances_table	1
14	2026_11_29_100011_create_notifications_table	1
15	2026_11_29_200001_create_session_notes_table	2
16	2026_11_30_000001_add_student_role_and_user_id_to_students	3
17	2026_11_30_000002_create_payments_table	4
18	2026_11_30_000003_create_mentor_payrolls_table	4
19	2026_12_02_000001_add_signup_details_to_students_and_mentors	5
\.


--
-- Data for Name: notifications; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.notifications (id, guardian_id, student_id, class_session_id, type, title, message, is_read, sent_at, created_at, updated_at, deleted_at) FROM stdin;
2	1	1	\N	info	Selamat Datang di Saung Academy 🎓	Halo Pak Hendra, terima kasih telah mendaftarkan putra Anda di Saung Academy. Pantau kehadiran anak Anda secara real-time melalui aplikasi ini.	t	2026-11-22 21:16:38	2026-11-29 21:16:38	2026-11-29 21:16:38	\N
1	1	1	1	check_in	Fauzan sudah hadir ✅	Ahmad Fauzan Wijaya telah check-in di kelas Matematika SD Kelas 5 pada pukul 08:55 WIB.	t	2026-11-29 08:55:00	2026-11-29 21:16:38	2026-11-29 21:31:30	\N
3	1	1	1	check_out	Kelas Selesai — Ananda Siap Dijemput	Sesi Matematika SD Kelas 5 untuk Ahmad Fauzan Wijaya telah berakhir pada pukul 10:30 WIB. Ananda sudah siap dijemput.	f	2026-12-02 21:23:06	2026-12-02 21:23:07	2026-12-02 21:23:07	\N
4	2	3	3	check_out	Kelas Selesai — Ananda Siap Dijemput	Sesi Web Development SMK untuk Rizky Aditya Pratama telah berakhir pada pukul 15:00 WIB. Ananda sudah siap dijemput.	f	2026-12-02 21:23:07	2026-12-02 21:23:07	2026-12-02 21:23:07	\N
\.


--
-- Data for Name: password_reset_tokens; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.password_reset_tokens (email, token, created_at) FROM stdin;
\.


--
-- Data for Name: payments; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.payments (id, invoice_code, enrollment_id, student_id, guardian_id, course_id, billing_period, sessions_count, amount, payment_method, sender_name, proof_reference, proof_image, status, paid_at, verified_by, verified_at, admin_note, created_at, updated_at) FROM stdin;
1	INV-202611-0001	1	1	1	1	November 2026	4	400000	Transfer Bank BCA	Hendra Wijaya	TRX-BCA-9928174	\N	paid	2026-11-27 17:56:38	1	2026-11-28 17:56:38	\N	2026-11-30 17:56:38	2026-11-30 17:56:38
2	INV-202611-0002	2	2	1	2	November 2026	4	240000	QRIS Saung Academy	Hendra Wijaya	QRIS-202611-4410	\N	pending_verification	2026-11-30 12:56:39	\N	\N	\N	2026-11-30 17:56:39	2026-11-30 17:56:39
3	INV-202611-0003	3	3	2	3	November 2026	4	300000	\N	\N	\N	\N	unpaid	\N	\N	\N	\N	2026-11-30 17:56:39	2026-11-30 17:56:39
\.


--
-- Data for Name: session_notes; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.session_notes (id, class_session_id, student_id, mentor_id, materi_dikuasai, area_perbaikan, skor_pemahaman, need_remedial, remedial_note, created_at, updated_at, deleted_at) FROM stdin;
1	1	1	1	Menguasai materi Matematika SD Kelas 5 dengan sangat baik serta menyelesaikan latihan mandiri dengan akurat.	Tingkatkan variasi latihan soal tingkat lanjut untuk persiapan evaluasi bulanan.	88	f	\N	2026-11-29 21:47:48	2026-11-29 21:47:48	\N
3	3	3	2	Memahami konsep dasar Web Development SMK dan mampu mengikuti latihan terbimbing bersama mentor.	Perlu penguatan pada latihan soal aplikasi bertingkat dan manajemen waktu pengerjaan.	66	t	Direkomendasikan mengikuti klinik belajar tambahan selama 30 menit pada pertemuan berikutnya.	2026-11-29 21:47:48	2026-11-29 22:31:02	\N
2	2	2	1	Menguasai materi English Conversation SMP dengan sangat baik serta menyelesaikan latihan mandiri dengan akurat.	Tingkatkan variasi latihan soal tingkat lanjut untuk persiapan evaluasi bulanan.	88	f	\N	2026-11-29 21:47:48	2026-11-29 22:31:02	\N
\.


--
-- Data for Name: sessions; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.sessions (id, user_id, ip_address, user_agent, payload, last_activity) FROM stdin;
74g0bwMJFUr7zYfnFUIF6dv0jWhw3MsDKzkYLUa6	1	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0	eyJfdG9rZW4iOiJiTnFzVkJ2eVV6eDVMQXFwa092dWhySmJBRXJCRmdOM1dlcWlicGxaIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pblwvY291cnNlcyIsInJvdXRlIjoiYWRtaW4uY291cnNlcy5pbmRleCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxLCJwYXNzd29yZF9oYXNoX3dlYiI6IjU2NTJmZjliM2UzMzBhYzA0OTQ4YTAxYzYwOTA1ZDQ4ZDU5OTExY2MyM2RlOTMxZjQ1N2U5MzMxZjY0NzU5NjQifQ==	1796272215
i61qg0J5ZwOB8NU9yFjj4tqJ7ihuQIE93IHwTs4V	2	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36	eyJfdG9rZW4iOiJDdUQzTW9yazkzekxaRmJkMTdqQ2ExMUgza0NTVUQ3bjlNcjlBdXdTIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9zY2FubmVyIiwicm91dGUiOiJzY2FubmVyLmluZGV4In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjIsInBhc3N3b3JkX2hhc2hfd2ViIjoiZTYwOGE2ZGFiY2I3YmRiZGQxMWUxNGEwYmRkMzNiYTVkZDliMjZlYjVkOWM5MzZhOGE1NzhiOTNjNGRmOWEwZCJ9	1796273121
7iwS7BJ0uEPxs4QCdL3r22bhpeNr0XHuy2nwxcVx	\N	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36	eyJfdG9rZW4iOiJkT3E4cTRoRFVESkNJZTJsOXNKVk9kUTRuamlGbFhxbkZaa1lJYzFDIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2xvZ2luIiwicm91dGUiOiJsb2dpbiJ9fQ==	1796272076
\.


--
-- Data for Name: student_guardian; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.student_guardian (id, student_id, guardian_id, is_primary, created_at, updated_at) FROM stdin;
1	1	1	t	2026-11-29 21:16:38	2026-11-29 21:16:38
2	2	1	t	2026-11-29 21:16:38	2026-11-29 21:16:38
3	2	2	f	2026-11-29 21:16:38	2026-11-29 21:16:38
4	3	2	t	2026-11-29 21:16:38	2026-11-29 21:16:38
\.


--
-- Data for Name: students; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.students (id, nis, full_name, nickname, education_level, grade, status, photo, created_at, updated_at, deleted_at, user_id, school_name) FROM stdin;
1	2026001	Ahmad Fauzan Wijaya	Fauzan	SD	5	active	\N	2026-11-29 21:16:38	2026-11-30 09:18:41	\N	7	\N
2	2026002	Nabila Putri Wijaya	Nabila	SMP	8	active	\N	2026-11-29 21:16:38	2026-11-30 09:18:41	\N	8	\N
3	2026003	Rizky Aditya Pratama	Rizky	SMA/SMK	11	active	\N	2026-11-29 21:16:38	2026-11-30 09:18:42	\N	9	\N
\.


--
-- Data for Name: subjects; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.subjects (id, name, description, created_at, updated_at, deleted_at) FROM stdin;
1	Matematika	Pelajaran matematika dasar hingga lanjutan meliputi aritmatika, aljabar, geometri, dan statistika.	2026-11-29 21:16:38	2026-11-29 21:16:38	\N
2	Bahasa Inggris	Kursus bahasa Inggris untuk komunikasi sehari-hari, grammar, reading, dan writing.	2026-11-29 21:16:38	2026-11-29 21:16:38	\N
3	Komputer & Coding	Pengenalan komputer, pemrograman dasar (Scratch, Python), hingga web development.	2026-11-29 21:16:38	2026-11-29 21:16:38	\N
\.


--
-- Data for Name: users; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.users (id, name, email, email_verified_at, password, role, phone, avatar, remember_token, created_at, updated_at, deleted_at) FROM stdin;
1	Admin Saung	admin@saungacademy.id	2026-11-29 21:16:37	$2y$12$0qFQO14pUqWOaLiPHh//J.sB9DG35dJXwlwFksdX0Y1Xfwshnh1RS	admin	081200000001	\N	dffq1IXpUiVJhyF1lh2hZCPGTXHlzjtVTkCTjAeYldHpi1FwPBDSyzh6BHsf	2026-11-29 21:16:37	2026-11-30 17:37:41	\N
7	Ahmad Fauzan Wijaya	siswa@saungacademy.id	\N	$2y$12$pV.jnO9Lc1PhjXJAj3/MSOixHfvDhzFY5JJ1CcjUk8G2Io3pKpoB.	student	\N	\N	0ePhQG7Wo3ZAmwyJbnxFBMZanTDuO0sxr3pKMNDuwRB7Ul8QOQbj29LU2u55	2026-11-30 09:18:41	2026-11-30 17:37:42	\N
3	Bu Siti Rahma	mentor2@saungacademy.id	2026-11-29 21:16:37	$2y$12$bjiKBcc.HasYOfMu9.I/f.Sy9WvCimCTjtBU1Q4lzoJANJurCo8k6	mentor	081300000002	\N	\N	2026-11-29 21:16:38	2026-11-30 17:37:41	\N
4	Hendra Wijaya	ortu@saungacademy.id	2026-11-29 21:16:38	$2y$12$xCtC1.d4qNOLLLy68DsZZ.keRNuRQ/QaThBvANOiiJ2uxQAvAUX7.	parent	081400000001	\N	\N	2026-11-29 21:16:38	2026-11-30 17:37:41	\N
5	Rina Marlina	ortu2@saungacademy.id	2026-11-29 21:16:38	$2y$12$9rK1a6IYF9QDpQkU8r43w.yRxAHiNG2s3eUCVEyFSRDLD7vVbTLT6	parent	081400000002	\N	\N	2026-11-29 21:16:38	2026-11-30 17:37:41	\N
8	Nabila Putri Wijaya	2026002@saungacademy.id	\N	$2y$12$7mJ4J73sVoTBgshmK/nWoeuv.AtL9Z2CdQjz4FqRelFrQq5d.r47S	student	\N	\N	\N	2026-11-30 09:18:41	2026-11-30 17:37:42	\N
9	Rizky Aditya Pratama	2026003@saungacademy.id	\N	$2y$12$sIM3AK4/s2RIURdGvggoC.TfU9WLwLKGe7ZP0lvg9PwpVkmCvaZTy	student	\N	\N	\N	2026-11-30 09:18:42	2026-11-30 17:37:42	\N
2	Pak Budi Santoso	mentor@saungacademy.id	2026-11-29 21:16:37	$2y$12$TMeqUEzjiANAbojRWpTn..Pykzu0Hjs00luNxqm1w03Em2fryS0C.	mentor	081300000001	\N	db5rNdFqWevBICVmc6h8WH1ucAtVEae98634BsUMaqZfIEbMtIGFJ908oxPa	2026-11-29 21:16:37	2026-11-30 17:37:42	\N
\.


--
-- Name: attendances_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.attendances_id_seq', 1, true);


--
-- Name: class_sessions_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.class_sessions_id_seq', 3, true);


--
-- Name: courses_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.courses_id_seq', 4, true);


--
-- Name: enrollments_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.enrollments_id_seq', 3, true);


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.failed_jobs_id_seq', 1, false);


--
-- Name: guardians_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.guardians_id_seq', 2, true);


--
-- Name: id_cards_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.id_cards_id_seq', 4, true);


--
-- Name: jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.jobs_id_seq', 1, false);


--
-- Name: mentor_payrolls_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.mentor_payrolls_id_seq', 3, true);


--
-- Name: mentors_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.mentors_id_seq', 2, true);


--
-- Name: migrations_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.migrations_id_seq', 19, true);


--
-- Name: notifications_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.notifications_id_seq', 4, true);


--
-- Name: payments_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.payments_id_seq', 3, true);


--
-- Name: session_notes_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.session_notes_id_seq', 3, true);


--
-- Name: student_guardian_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.student_guardian_id_seq', 4, true);


--
-- Name: students_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.students_id_seq', 3, true);


--
-- Name: subjects_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.subjects_id_seq', 3, true);


--
-- Name: users_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.users_id_seq', 9, true);


--
-- Name: attendances attendances_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.attendances
    ADD CONSTRAINT attendances_pkey PRIMARY KEY (id);


--
-- Name: attendances attendances_student_id_class_session_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.attendances
    ADD CONSTRAINT attendances_student_id_class_session_id_unique UNIQUE (student_id, class_session_id);


--
-- Name: cache_locks cache_locks_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cache_locks
    ADD CONSTRAINT cache_locks_pkey PRIMARY KEY (key);


--
-- Name: cache cache_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cache
    ADD CONSTRAINT cache_pkey PRIMARY KEY (key);


--
-- Name: class_sessions class_sessions_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.class_sessions
    ADD CONSTRAINT class_sessions_pkey PRIMARY KEY (id);


--
-- Name: courses courses_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.courses
    ADD CONSTRAINT courses_pkey PRIMARY KEY (id);


--
-- Name: enrollments enrollments_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.enrollments
    ADD CONSTRAINT enrollments_pkey PRIMARY KEY (id);


--
-- Name: enrollments enrollments_student_id_course_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.enrollments
    ADD CONSTRAINT enrollments_student_id_course_id_unique UNIQUE (student_id, course_id);


--
-- Name: failed_jobs failed_jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_pkey PRIMARY KEY (id);


--
-- Name: failed_jobs failed_jobs_uuid_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_uuid_unique UNIQUE (uuid);


--
-- Name: guardians guardians_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.guardians
    ADD CONSTRAINT guardians_pkey PRIMARY KEY (id);


--
-- Name: id_cards id_cards_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.id_cards
    ADD CONSTRAINT id_cards_pkey PRIMARY KEY (id);


--
-- Name: id_cards id_cards_qr_code_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.id_cards
    ADD CONSTRAINT id_cards_qr_code_unique UNIQUE (qr_code);


--
-- Name: job_batches job_batches_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.job_batches
    ADD CONSTRAINT job_batches_pkey PRIMARY KEY (id);


--
-- Name: jobs jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jobs
    ADD CONSTRAINT jobs_pkey PRIMARY KEY (id);


--
-- Name: mentor_payrolls mentor_payrolls_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.mentor_payrolls
    ADD CONSTRAINT mentor_payrolls_pkey PRIMARY KEY (id);


--
-- Name: mentor_payrolls mentor_payrolls_slip_code_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.mentor_payrolls
    ADD CONSTRAINT mentor_payrolls_slip_code_unique UNIQUE (slip_code);


--
-- Name: mentors mentors_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.mentors
    ADD CONSTRAINT mentors_pkey PRIMARY KEY (id);


--
-- Name: migrations migrations_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.migrations
    ADD CONSTRAINT migrations_pkey PRIMARY KEY (id);


--
-- Name: notifications notifications_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.notifications
    ADD CONSTRAINT notifications_pkey PRIMARY KEY (id);


--
-- Name: password_reset_tokens password_reset_tokens_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.password_reset_tokens
    ADD CONSTRAINT password_reset_tokens_pkey PRIMARY KEY (email);


--
-- Name: payments payments_invoice_code_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.payments
    ADD CONSTRAINT payments_invoice_code_unique UNIQUE (invoice_code);


--
-- Name: payments payments_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.payments
    ADD CONSTRAINT payments_pkey PRIMARY KEY (id);


--
-- Name: session_notes session_notes_class_session_id_student_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.session_notes
    ADD CONSTRAINT session_notes_class_session_id_student_id_unique UNIQUE (class_session_id, student_id);


--
-- Name: session_notes session_notes_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.session_notes
    ADD CONSTRAINT session_notes_pkey PRIMARY KEY (id);


--
-- Name: sessions sessions_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.sessions
    ADD CONSTRAINT sessions_pkey PRIMARY KEY (id);


--
-- Name: student_guardian student_guardian_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.student_guardian
    ADD CONSTRAINT student_guardian_pkey PRIMARY KEY (id);


--
-- Name: student_guardian student_guardian_student_id_guardian_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.student_guardian
    ADD CONSTRAINT student_guardian_student_id_guardian_id_unique UNIQUE (student_id, guardian_id);


--
-- Name: students students_nis_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.students
    ADD CONSTRAINT students_nis_unique UNIQUE (nis);


--
-- Name: students students_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.students
    ADD CONSTRAINT students_pkey PRIMARY KEY (id);


--
-- Name: subjects subjects_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.subjects
    ADD CONSTRAINT subjects_pkey PRIMARY KEY (id);


--
-- Name: users users_email_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_email_unique UNIQUE (email);


--
-- Name: users users_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_pkey PRIMARY KEY (id);


--
-- Name: cache_expiration_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX cache_expiration_index ON public.cache USING btree (expiration);


--
-- Name: cache_locks_expiration_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX cache_locks_expiration_index ON public.cache_locks USING btree (expiration);


--
-- Name: failed_jobs_connection_queue_failed_at_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX failed_jobs_connection_queue_failed_at_index ON public.failed_jobs USING btree (connection, queue, failed_at);


--
-- Name: jobs_queue_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX jobs_queue_index ON public.jobs USING btree (queue);


--
-- Name: sessions_last_activity_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX sessions_last_activity_index ON public.sessions USING btree (last_activity);


--
-- Name: sessions_user_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX sessions_user_id_index ON public.sessions USING btree (user_id);


--
-- Name: attendances attendances_class_session_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.attendances
    ADD CONSTRAINT attendances_class_session_id_foreign FOREIGN KEY (class_session_id) REFERENCES public.class_sessions(id) ON DELETE CASCADE;


--
-- Name: attendances attendances_id_card_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.attendances
    ADD CONSTRAINT attendances_id_card_id_foreign FOREIGN KEY (id_card_id) REFERENCES public.id_cards(id) ON DELETE SET NULL;


--
-- Name: attendances attendances_student_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.attendances
    ADD CONSTRAINT attendances_student_id_foreign FOREIGN KEY (student_id) REFERENCES public.students(id) ON DELETE CASCADE;


--
-- Name: class_sessions class_sessions_course_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.class_sessions
    ADD CONSTRAINT class_sessions_course_id_foreign FOREIGN KEY (course_id) REFERENCES public.courses(id) ON DELETE CASCADE;


--
-- Name: class_sessions class_sessions_mentor_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.class_sessions
    ADD CONSTRAINT class_sessions_mentor_id_foreign FOREIGN KEY (mentor_id) REFERENCES public.mentors(id) ON DELETE CASCADE;


--
-- Name: courses courses_mentor_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.courses
    ADD CONSTRAINT courses_mentor_id_foreign FOREIGN KEY (mentor_id) REFERENCES public.mentors(id) ON DELETE CASCADE;


--
-- Name: courses courses_subject_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.courses
    ADD CONSTRAINT courses_subject_id_foreign FOREIGN KEY (subject_id) REFERENCES public.subjects(id) ON DELETE CASCADE;


--
-- Name: enrollments enrollments_course_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.enrollments
    ADD CONSTRAINT enrollments_course_id_foreign FOREIGN KEY (course_id) REFERENCES public.courses(id) ON DELETE CASCADE;


--
-- Name: enrollments enrollments_student_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.enrollments
    ADD CONSTRAINT enrollments_student_id_foreign FOREIGN KEY (student_id) REFERENCES public.students(id) ON DELETE CASCADE;


--
-- Name: guardians guardians_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.guardians
    ADD CONSTRAINT guardians_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: id_cards id_cards_student_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.id_cards
    ADD CONSTRAINT id_cards_student_id_foreign FOREIGN KEY (student_id) REFERENCES public.students(id) ON DELETE CASCADE;


--
-- Name: mentor_payrolls mentor_payrolls_disbursed_by_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.mentor_payrolls
    ADD CONSTRAINT mentor_payrolls_disbursed_by_foreign FOREIGN KEY (disbursed_by) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: mentor_payrolls mentor_payrolls_mentor_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.mentor_payrolls
    ADD CONSTRAINT mentor_payrolls_mentor_id_foreign FOREIGN KEY (mentor_id) REFERENCES public.mentors(id) ON DELETE CASCADE;


--
-- Name: mentors mentors_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.mentors
    ADD CONSTRAINT mentors_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: notifications notifications_class_session_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.notifications
    ADD CONSTRAINT notifications_class_session_id_foreign FOREIGN KEY (class_session_id) REFERENCES public.class_sessions(id) ON DELETE SET NULL;


--
-- Name: notifications notifications_guardian_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.notifications
    ADD CONSTRAINT notifications_guardian_id_foreign FOREIGN KEY (guardian_id) REFERENCES public.guardians(id) ON DELETE CASCADE;


--
-- Name: notifications notifications_student_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.notifications
    ADD CONSTRAINT notifications_student_id_foreign FOREIGN KEY (student_id) REFERENCES public.students(id) ON DELETE CASCADE;


--
-- Name: payments payments_course_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.payments
    ADD CONSTRAINT payments_course_id_foreign FOREIGN KEY (course_id) REFERENCES public.courses(id) ON DELETE CASCADE;


--
-- Name: payments payments_enrollment_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.payments
    ADD CONSTRAINT payments_enrollment_id_foreign FOREIGN KEY (enrollment_id) REFERENCES public.enrollments(id) ON DELETE SET NULL;


--
-- Name: payments payments_guardian_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.payments
    ADD CONSTRAINT payments_guardian_id_foreign FOREIGN KEY (guardian_id) REFERENCES public.guardians(id) ON DELETE SET NULL;


--
-- Name: payments payments_student_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.payments
    ADD CONSTRAINT payments_student_id_foreign FOREIGN KEY (student_id) REFERENCES public.students(id) ON DELETE CASCADE;


--
-- Name: payments payments_verified_by_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.payments
    ADD CONSTRAINT payments_verified_by_foreign FOREIGN KEY (verified_by) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: session_notes session_notes_class_session_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.session_notes
    ADD CONSTRAINT session_notes_class_session_id_foreign FOREIGN KEY (class_session_id) REFERENCES public.class_sessions(id) ON DELETE CASCADE;


--
-- Name: session_notes session_notes_mentor_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.session_notes
    ADD CONSTRAINT session_notes_mentor_id_foreign FOREIGN KEY (mentor_id) REFERENCES public.mentors(id) ON DELETE CASCADE;


--
-- Name: session_notes session_notes_student_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.session_notes
    ADD CONSTRAINT session_notes_student_id_foreign FOREIGN KEY (student_id) REFERENCES public.students(id) ON DELETE CASCADE;


--
-- Name: student_guardian student_guardian_guardian_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.student_guardian
    ADD CONSTRAINT student_guardian_guardian_id_foreign FOREIGN KEY (guardian_id) REFERENCES public.guardians(id) ON DELETE CASCADE;


--
-- Name: student_guardian student_guardian_student_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.student_guardian
    ADD CONSTRAINT student_guardian_student_id_foreign FOREIGN KEY (student_id) REFERENCES public.students(id) ON DELETE CASCADE;


--
-- Name: students students_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.students
    ADD CONSTRAINT students_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- PostgreSQL database dump complete
--

\unrestrict brkp9EmPfKlxgvPRSWf0vYHOS1fPuBz6Gr602v8eJhhWHZA0sq1Df06crxlOjqn

