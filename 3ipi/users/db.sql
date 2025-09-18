CREATE DATABASE socialnetwork;
USE social_network;
CREATE TABLE login(
    id int auto_increment PRIMARY KEY,
    email varchar(255) not null,
    password varchar(255) not null,
    salt varchar(8)
);

CREATE TABLE users(
    id int auto_increment PRIMARY KEY,
    login_id int,
    name varchar(16),
    phot text,
    bio varchar(512),
    foreign KEY (login_id) references login(id)
);

CREATE TABLE apikey(
    hash varchar(255),
    user_id int,
    expires date,
    foreign KEY (user_id) references users(id)
);

CCREATE table posts(
    id int auto_increment PRIMARY KEY,
    USER_id int,
    content text,
    likes int,
    comments int,
    created_at date
);
 
CREATE table comments(
    id int auto_increment PRIMARY KEY,
    USER_id int,
    content text,
    likes int,
    post_id int,
    created_at date 
);
 
CREATE table likes (
    id int auto_increment PRIMARY KEY,
    parent_type varchar(16),
    parent_id int,
    user_id int
);

