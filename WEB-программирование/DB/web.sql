



create table user_type (
	type_id tinyint primary key auto_increment not null,
    type_name varchar(30) not null,
    type_rights varchar(100) not null
);

create table `user` (
	user_id smallint auto_increment not null, 
    surname varchar(100) not null,
	`name` varchar(100) not null,
    patronymic varchar(100) not null,
    email varchar(100) not null,
    `password` varchar(100) not null,
    type_id tinyint not null,
    primary key (user_id, type_id),
    foreign key (type_id) references user_type (type_id)
);

create table post (
	post_id smallint primary key auto_increment not null,
    topic varchar(30) not null,
    `description` varchar(2048) not null,
	`date` varchar(10) not null,
    URL varchar(200) not null
);

create table `like` (
	like_id smallint auto_increment not null,
    user_id smallint not null,
    post_id smallint not null,
	estimation tinyint not null,
    primary key (like_id, user_id, post_id),
    foreign key (user_id) references `user` (user_id),
    foreign key (post_id) references post (post_id)
);

insert into user_type(type_name, type_rights) values ('авторизованный пользователь', 'vl');
insert into user_type(type_name, type_rights) values ('админ', 'vlsdu');

insert into post(topic, `description`, `date`, URL) values ('Котик', 'Милый кот', '2024-19-11', 'https://avatars.mds.yandex.net/i?id=bd7f637203e77cc347353ab6a8e59390_l-10505338-images-thumbs&n=13');
