export type LenderSubmissionDataWithResponseType = App.Data.Applications.LenderSubmissionData & {
  submissionResponse: {
    errors: {
      [key: string]: string[];
    };
  };
};

export type SubmitApiStatusErrorResponseType = {
  response?: {
    data?: {
      message?: string;
    };
  };
};
