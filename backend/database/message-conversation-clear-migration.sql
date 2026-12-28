-- StudentRide: side-specific chat clearing (does not delete message history)
CREATE TABLE IF NOT EXISTS message_conversation_clears (
  id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  student_id BIGINT(20) UNSIGNED NOT NULL,
  viewer_role ENUM('admin','student') NOT NULL,
  viewer_id BIGINT(20) UNSIGNED NOT NULL,
  cleared_through_message_id BIGINT(20) UNSIGNED NOT NULL DEFAULT 0,
  cleared_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_message_clear_viewer (student_id, viewer_role, viewer_id),
  KEY idx_message_clear_viewer (viewer_role, viewer_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
