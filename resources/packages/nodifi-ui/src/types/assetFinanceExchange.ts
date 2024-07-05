export type DashboardFiltersType = {
  dateFrom: {
    active: boolean;
    value: string | null;
  };
  dateTo: {
    active: boolean;
    value: string | null;
  };
  submittedBy: {
    active: boolean;
    value: string;
  };
  partner: {
    active: boolean;
    value: string;
  };
  status: {
    active: boolean;
    value: string;
  };
};
