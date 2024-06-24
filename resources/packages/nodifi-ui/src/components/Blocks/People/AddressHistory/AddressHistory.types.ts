export type AddressData = {
  id: string;
  type: string;
  address: string;
  from: string | null;
  to: string | null;
};

export interface AddressHistoryProps {
  addresses?: App.ApplicationForms.People.Data.Responses.OccupancyData[];
  onAddAddress?: () => void;
  onCopyExistingAddress?: () => void;
  onCopyApplicantAddressHistory?: () => void;
  onDelete?: (occupancy?: string) => void;
  onEdit?: (id: string | null) => void;
}
