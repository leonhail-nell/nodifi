import { NodeData } from '@/types';
import { StackProps } from '@mui/material';

export interface NavBarNodeProps extends StackProps {
  title: string;
  hideBackButton?: boolean;
  heading?: boolean;
  data: NodeData;
  abn?: string;
  acn?: string;
  email?: string;
  mobileNumber?: string;
  kind?: App.Data.KindData;
  partKind?: App.Data.KindData;
}
