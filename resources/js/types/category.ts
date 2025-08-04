import { Audit } from "./audit";

export default interface Category {
    id: string;
    name: string;
    audits: Audit[];
}
