import { Audit } from "./audit";
import Category from "./category";
import Customer from "./customer";

export default interface Interaction {
    id: string;
    customer_id?: string;
    category_id?: string;
    subject: string;
    notes?: string[];
    interaction_date?: string;
    is_followup: boolean;
    pdf_path?: string;
    customer?: Customer;
    category?: Category;
    audits: Audit[] 
}
