export type AddressData = {
  id: string;
  type: string;
  address: string;
  from: string | null;
  to: string | null;
};

export interface AddressHistoryProps {
  addresses?: AddressData[];
  onAddAddress?: () => void;
  onCopyExistingAddress?: () => void;
  onCopyApplicantAddressHistory?: () => void;
  onDelete?: (id: string) => void;
  onEdit?: (id: string) => void;
}
