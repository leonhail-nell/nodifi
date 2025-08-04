export interface ClientDocumentRequestSendToOptionsType {
  id: string;
  name: string;
  phone?: string;
  email?: string;
  isExternal?: boolean;
  hasRequestsViaEmail?: boolean;
  hasRequestsViaPhone?: boolean;
}
