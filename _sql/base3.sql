CREATE DATABASE IF NOT EXISTS unity CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE unity;
-- --------------------------------------------------------
set foreign_key_checks =0;
-- creation of all tables required

-- first we creat the tables required by other
-- to simplifyed debuging.
-- profil of the user
-- it can be: admin, user...

DROP TABLE IF EXISTS profil;
CREATE TABLE profil(
	pro_id INT not null auto_increment primary key,
	pro_nom VARCHAR(20) 
)ENGINE=innoDB;

-- the table programe
-- this table simply make us able to organize each categorie in different programe howned by prismalab
drop table if exists programe;
create table programe(
	prog_id int not null auto_increment primary key,
	prog_nom varchar(200)
	)ENGINE=innoDB;

-- the table categorie contain as his name teling it
-- the differents categories of articles to order them.

drop table if exists categorie;
create table categorie(
	cat_id int not null auto_increment primary key,
	cat_programe int not null,
	cat_nom varchar(200)
	)
ENGINE=innoDB;

-- adresse is a table made to store postall adress of users who are playing accessibility_bounty
-- some firms may be interested in sending physicall products as a present to peoples who are completing thers chalange
-- As a user can have more of one adresse, we should store adress on his hown table linking each to a user.
DROP TABLE IF EXISTS address;
CREATE TABLE adress(
	adr_id INT not null auto_increment primary key,
	adr_user int not null,
	adr_title varchar(50),
	adr_rec_firstname varchar(100),
	adr_rec_lastname varchar(100),
	adr_street varchar(250),
	adr_complement varchar(250),
	adr_postallcode varchar(10),
	adr_citty varchar(200),
	adr_country int not null
)ENGINE=innoDB;

-- tocken is  a table containing unic and temporar tocken to authentify user
-- in some actions like changing mail,
-- confirming mail account, this sort of task.

DROP TABLE IF EXISTS tocken;
CREATE TABLE tocken(
	toc_id INT not null auto_increment primary key,
	toc_user int not null,
	toc_generated datetime,
	toc_key VARCHAR(100) 
)ENGINE=innoDB;

-- this table will store the newsleter we are working on
-- to be able to work day by day on a mail to send it on the end of the month with all the infos.

DROP TABLE IF EXISTS newsleter;
CREATE TABLE newsleter(
	new_id int not null auto_increment primary key,
	new_subject VARCHAR(250) not null,
	new_date date,
	new_contain text
)ENGINE=innoDB;

-- enterprise represent every firms registered on prismalab, which are sending, managing every chalanges proposed on ours plateforme.
DROP TABLE IF EXISTS enterprise;
CREATE TABLE enterprise(
	ent_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
	ent_name VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
	ent_mail varchar(300) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin unique,
	ent_telephone varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
	ent_adress varchar(600) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
	ent_siren varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin unique,
	ent_validation bool,
	ent_profil_update_on datetime,
	index enterprisename (ent_name)
)ENGINE=InnoDB;

-- rrl_managers is the relation betwin each enterprises and users ruling it.
DROP TABLE IF EXISTS rll_manager;
CREATE TABLE rll_manager(
	rlm_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
	rlm_manager int not null,
	rlm_enterprise int not null
)ENGINE=InnoDB;

-- the users is all the peoples registered on prismalab able to comment on the articles and use all the advanced functions.

DROP TABLE IF EXISTS user;
CREATE TABLE user(
	use_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
	use_name VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin unique,
	use_mail varchar(300) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin unique,
	use_password varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
	use_profil int not null,
	use_profil_update_on datetime,
	use_last_profil int not null,
	use_newsletter int not null,
	use_level int not null,
	use_xp int,
	index username (use_name),
	index usermail (use_mail)
)ENGINE=InnoDB;

-- comment will receved in the future version the capability to 
-- post comments for users to make comunication and question
-- and be the center to regroupe many discutions on audiogaming.

drop table if exists comment;
CREATE TABLE comment(
	com_id INT NOT NULL  AUTO_INCREMENT PRIMARY KEY,
	com_texte text,
	com_user int Not null,
	com_article int not null,
	com_published int not null,
	com_date DATETIME
)ENGINE=innoDB;

DROP TABLE IF EXISTS article;
CREATE TABLE article(
	art_id INT NOT NULL  AUTO_INCREMENT PRIMARY KEY,
	art_user int not null,
	art_categorie int not null,
	art_date datetime,
	art_published int not null,
	art_titre VARCHAR(500),
	index artitle (art_titre),
	art_text text
)ENGINE=innoDB;

DROP TABLE IF EXISTS etablissement;
CREATE TABLE etablissement(
	eta_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
	eta_nom varchar(300),
	eta_telephone varchar(15),
	eta_fax varchar(15),
	eta_adresse varchar(600),
	eta_description text,
	eta_handicape int not null,
	eta_pays int not null,
	index etanom (eta_nom)
) ENGINE=InnoDB;

DROP TABLE IF EXISTS vote;
CREATE TABLE vote (
	vot_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
	vot_votant int not null,
	vot_resseveur int not null,
	vot_stare int,
	vot_dtm datetime,
	vot_critique text,
	vot_published bool
) ENGINE=InnoDB;

drop table if exists handicape;
create table handicape(
hand_id int not null auto_increment primary key,
hand_nom varchar(800)
)ENGINE=InnoDB;

DROP TABLE IF EXISTS pays;
CREATE TABLE pays(
	pay_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
	pay_nom varchar(80)
)ENGINE=InnoDB;

DROP TABLE IF EXISTS langage;
CREATE TABLE langage(
	lan_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
	lan_nom varchar(80)
) ENGINE=InnoDB;

DROP TABLE IF EXISTS rllangage;
CREATE TABLE rllangage(
	rll_langage int not null,
	rll_etablissement int not null,
	primary key (rll_langage, rll_etablissement)
)ENGINE=InnoDB;

DROP TABLE IF EXISTS suggestion;
CREATE TABLE suggestion(
	sug_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
	sug_nom varchar(50),
	sug_telephone varchar(15),
	sug_fax varchar(15),
	sug_adresse varchar(300),
	sug_description text,
	sug_handicape int not null,
	sug_pays int not null,
	sug_langages varchar(100)
)ENGINE=InnoDB;

-- integrity constraint on all tables.

SET FOREIGN_KEY_CHECKS=1 ;

-- a user got a profil and can not be without a profil.
ALTER TABLE user ADD CONSTRAINT profilrequired FOREIGN KEY (use_profil) REFERENCES profil(pro_id);

-- a article got a redactor and can't exists without one.
ALTER TABLE article ADD CONSTRAINT otorequired FOREIGN KEY (art_user) REFERENCES user(use_id) ON DELETE CASCADE;

-- a comment got a redactor and can't exists without peoples to write him
ALTER TABLE comment ADD CONSTRAINT postrequired FOREIGN KEY (com_user) REFERENCES user(use_id) ON DELETE CASCADE;

-- a comment got a article else this comment can't exists.
ALTER TABLE comment ADD CONSTRAINT articlerequired FOREIGN KEY (com_article) REFERENCES article(art_id) ON DELETE CASCADE;

-- a categorie got a programe to be linkable in a tree
ALTER TABLE categorie ADD CONSTRAINT programerequired FOREIGN KEY (cat_programe) REFERENCES programe(prog_id);

-- an article got a categorie to be orderable.
ALTER TABLE article ADD CONSTRAINT categoriequired FOREIGN KEY (art_categorie) REFERENCES categorie(cat_id);

-- a tocken is linked to a user
ALTER TABLE tocken ADD CONSTRAINT tockenuser FOREIGN KEY (toc_user) REFERENCES user(use_id) ON DELETE CASCADE;

-- a vot got a user who made it
alter table vote add constraint cs1 foreign key (vot_votant) references user(use_id) on delete cascade;

-- a vot is allways pointed to a structure
alter table vote add constraint cs2 foreign key (vot_resseveur) references etablissement(eta_id) on delete cascade;

-- a structure allways recieve a kind of public
alter table etablissement add constraint cs3 foreign key (eta_handicape) references handicape(hand_id);

-- a structure is allways located in a country
alter table etablissement add constraint cs4 foreign key (eta_pays) references pays(pay_id);

-- special foreign key permiting to link a language with a structure (that field point to the language in the relation's table)
alter table rllangage add constraint cs5 foreign key (rll_langage) references langage(lan_id);

-- second piece of the mechanisme permiting to match a structure with various spoken language inside of it (that part point to the structure)
alter table rllangage add constraint cs6 foreign key (rll_etablissement) references etablissement(eta_id);

-- a suggested structure is suposed to recieve a kind of public
alter table suggestion add constraint cs7 foreign key (sug_handicape) references handicape(hand_id);

-- a suggested structure is supposed to be somewere around the glob, so probably more in a existing country then midlle of the sea.
alter table suggestion add constraint cs8 foreign key (sug_pays) references pays(pay_id);

-- a adress is strongly linked to a user
alter table adress add constraint cs9 foreign key (adr_user) references user(use_id) on delete cascade;

-- a adress is linked to a country
alter table adress add constraint cs10 foreign key (adr_country) references pays(pay_id) on delete cascade;

-- setting up relation betwin managers and enterprises
alter table rll_manager add constraint cs11 foreign key (rlm_manager) references user(use_id) on delete cascade;
alter table rll_manager add constraint cs12 foreign key (rlm_enterprise) references enterprise(ent_id) on delete cascade;

-- default dataset for profils.

INSERT INTO profil VALUES
(null, 'mail validation'),
(null, 'tmp bannishment'),
(null, 'bannishment'),
(null, 'Utilisateur'),
(null, 'scoper'),
(null, 'Modérateur'),
(null, 'Administrateur');
insert into programe values
(null, "prismalab (actu principale)"),
(null, "écoprisme (vert, malin, inclusif)"),
(null, "prisme-trotteur (voyage malin et accessible)"),
(null, "prisme pétillant (la cuisine débrouille et inclusive)");

insert into categorie values
(null, 1, "news du site"),
(null, 1, "news des créatifs"),
(null, 2, "jardinage"),
(null, 2, "bricolage"),
(null, 2, "entretiens de la maison"),
(null, 2, "soin et hygiène personnel"),
(null, 2, "couture"),
(null, 2, "tricot"),
(null, 2, "crochet"),
(null, 3, "Récits de voyage"),
(null, 4, "recette du monde (revisitées)");

insert into pays values
(null, "france");
insert into langage values
(null, "français");
