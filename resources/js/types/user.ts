import { Audit } from "./audit";

export interface Users {
    id: number;
    name: string;
    role_id: number;
    email: string;
    password?: string;
    role: Roles;
    audits: Audit[];
}
export interface Roles {
    id: number;
    name: string;
}