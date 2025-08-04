import { Users } from "./user";

export interface Audit {
  id: number;
  user_type: string;
  user_id: number;
  event: string;
  auditable_type: string;
  auditable_id: string;
  old_values: Record<string, any>;
  new_values: Record<string, any>;
  url: string;
  ip_address: string;
  user_agent: string;
  tags: string | null;
  created_at: string;
  updated_at: string;
  user?: Users;
}
