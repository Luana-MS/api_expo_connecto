create database natworkPost;

use natworkPost;

CREATE table posts(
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