import { StackProps } from '@mui/material';

export interface NavBarNodeProps extends StackProps {
  title: string;
  heading?: boolean;
  abn?: string;
  acn?: string;
  email?: string;
  mobileNumber?: string;
  kind?: App.Data.KindData;
  partKind?: App.Data.KindData;
}
