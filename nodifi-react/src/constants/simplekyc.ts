export const ReportOptions = {
  RunFill: 'run-fill',
  RunReview: 'run-review',
} as const;
export type KeyOfReportOptions = keyof typeof ReportOptions;
export type TypeOfReportOptions = (typeof ReportOptions)[KeyOfReportOptions];
