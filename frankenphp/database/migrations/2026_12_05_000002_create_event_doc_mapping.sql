create table pre_docs_events_mapping(
    `id` bigint unsigned NOT NULL AUTO_INCREMENT,
    `event_id` bigint not null ,
    `doc_id` bigint not null,
    `indate` bigint DEFAULT '0' COMMENT '创建时间',
    PRIMARY KEY (`id`),
    key `pre_event_doc_mapping_event_id_idx`(`event_id`),
    key `pre_event_doc_mapping_doc_id_idx`(`doc_id`)
);

ALTER TABLE `pre_docs_events_mapping` ADD UNIQUE KEY `uk_event_doc` (`event_id`, `doc_id`);
