import { Option, TabHeader, TableHeaders } from '@/types';

export const abnTabItem = {
  current: 'Current',
  historical: 'Historical',
} as const;

export const abnTableData = {
  name: 'name',
  abn: 'abn',
  location: 'location',
} as const;

export const tabItems: Option[] = [
  { id: 0, value: abnTabItem.current },
  { id: 1, value: abnTabItem.historical },
];

export const sortOption: Option[] = [
  { id: abnTableData.abn, value: abnTableData.abn, text: 'ABN' },
  { id: abnTableData.name, value: abnTableData.name, text: 'Name' },
  { id: abnTableData.location, value: abnTableData.location, text: 'Location' },
];

export const headers: TableHeaders[] = [
  { id: abnTableData.abn, text: 'ABN', field: abnTableData.abn, minWidth: 170, align: 'left' },
  {
    id: abnTableData.name,
    text: 'Name',
    field: abnTableData.name,
    minWidth: 170,
    align: 'left',
  },
  {
    id: abnTableData.location,
    text: 'Location',
    field: abnTableData.location,
    minWidth: 170,
    align: 'left',
  },
];

export const tabHeaders: TabHeader[] = [
  { text: 'ABN', dataField: 'identifierValue', dataKey: 'ABN' },
  { text: 'ACN', dataField: '', dataKey: 'ASICNumber' },
  {
    text: 'Entity Name',
    dataField: 'organisationName',
    dataKey: 'mainName',
  },
  {
    text: 'Legal Name',
    dataField: 'givenName',
    dataKey: 'legalName',
  },
  {
    text: 'Business Name',
    dataField: 'organisationName',
    dataKey: 'businessName',
  },
  { text: 'ABN Status', dataField: 'effectiveFrom', dataKey: 'entityStatus' },
  { text: 'Entity Type', dataField: 'entityDescription', dataKey: 'entityType' },
  { text: 'Goods and Services Tax (GST)', dataField: 'effectiveFrom', dataKey: 'goodsAndServicesTax' },
  {
    text: 'Main Business Location',
    dataField: 'stateCode|postcode',
    dataKey: 'mainBusinessPhysicalAddress',
  },
];
