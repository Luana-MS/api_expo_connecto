create database socialnetwork;

use socialnetwork;

create table login (
    id int AUTO_INCREMENT primary key,
    email VARCHAR(255) not null,
    password VARCHAR(255)not null,
    salt VARCHAR(8)
);

create table users(
    id int  AUTO_INCREMENT primary key,
    login_id int,
    name VARCHAR(16),
    photo text,
    bio VARCHAR(512),
    foreign key (login_id) references login(id) 
);

create table apikey(
    hash VARCHAR(255),
    user_id int,
    expires date,
    foreign key (user_id) references users(id)
);
