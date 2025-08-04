import { Audit } from "./audit";
import Interaction from "./interaction";

export default interface Customer {
    id: string;
    name: string;
    number: string;
    email: string;
    address?: string;
    company?: string;
    extra_info?: string[];
    is_active: number;
    interactions: Interaction[];
    audits: Audit[]
}
