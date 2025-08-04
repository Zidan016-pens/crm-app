export interface CustomerFilter {
  search?: string;
  is_active?: string; // "1", "0", or ""
  sort?: string;      // "name", "-created_at", etc.
}
