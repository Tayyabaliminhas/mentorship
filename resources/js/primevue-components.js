// primevue-components.js
import Sidebar from "primevue/sidebar";
import InputText from "primevue/inputtext";
import InputMask from "primevue/inputmask";
import Password from "primevue/password";
import Calendar from "primevue/calendar";
import DataTable from "primevue/datatable";
import Column from "primevue/column";
import ColumnGroup from "primevue/columngroup";
import Row from "primevue/row";
import AutoComplete from "primevue/autocomplete";
import CascadeSelect from "primevue/cascadeselect";
import Checkbox from "primevue/checkbox";
import Chips from "primevue/chips";
import ColorPicker from "primevue/colorpicker";
import Dropdown from "primevue/dropdown";
import FloatLabel from "primevue/floatlabel";
import IconField from "primevue/iconfield";
import InputIcon from "primevue/inputicon";
import InputGroup from "primevue/inputgroup";
import InputGroupAddon from "primevue/inputgroupaddon";
import InputOtp from "primevue/inputotp";
import InputNumber from "primevue/inputnumber";
import InputSwitch from "primevue/inputswitch";
import Knob from "primevue/knob";
import Listbox from "primevue/listbox";
import MultiSelect from "primevue/multiselect";
import RadioButton from "primevue/radiobutton";
import Button from "primevue/button";
import Rating from "primevue/rating";
import SelectButton from "primevue/selectbutton";
import Slider from "primevue/slider";
import Textarea from "primevue/textarea";
import ToggleButton from "primevue/togglebutton";
import TreeSelect from "primevue/treeselect";
import TriStateCheckbox from "primevue/tristatecheckbox";
import SpeedDial from "primevue/speeddial";
import SplitButton from "primevue/splitbutton";
import DataView from "primevue/dataview";
import DataViewLayoutOptions from "primevue/dataviewlayoutoptions"; // optional
import OrderList from "primevue/orderlist";
import OrganizationChart from "primevue/organizationchart";
import Paginator from "primevue/paginator";
import PickList from "primevue/picklist";
import Timeline from "primevue/timeline";
import Tree from "primevue/tree";
import TreeTable from "primevue/treetable";
import VirtualScroller from "primevue/virtualscroller";
import Accordion from "primevue/accordion";
import AccordionTab from "primevue/accordiontab";
import Card from "primevue/card";
import DeferredContent from "primevue/deferredcontent";
import Divider from "primevue/divider";
import ScrollPanel from "primevue/scrollpanel";
import Panel from "primevue/panel";
import Splitter from "primevue/splitter";
import SplitterPanel from "primevue/splitterpanel";
import Stepper from "primevue/stepper";
import StepperPanel from "primevue/stepperpanel";
import Fieldset from "primevue/fieldset";
import TabView from "primevue/tabview";
import TabPanel from "primevue/tabpanel";
import Toolbar from "primevue/toolbar";
import FileUpload from "primevue/fileupload";
import Breadcrumb from "primevue/breadcrumb";
import ContextMenu from "primevue/contextmenu";
import Dock from "primevue/dock";
import Menu from "primevue/menu";
import Menubar from "primevue/menubar";
import MegaMenu from "primevue/megamenu";
import Steps from "primevue/steps";
import TabMenu from "primevue/tabmenu";
import TieredMenu from "primevue/tieredmenu";
import ConfirmDialog from "primevue/confirmdialog";
import ConfirmPopup from "primevue/confirmpopup";
import Dialog from "primevue/dialog";
import DynamicDialog from "primevue/dynamicdialog";
import OverlayPanel from "primevue/overlaypanel";
import Tooltip from "primevue/tooltip";
import InlineMessage from "primevue/inlinemessage";
import Message from "primevue/message";
import Toast from "primevue/toast";
import Carousel from "primevue/carousel";
import Galleria from "primevue/galleria";
import Image from "primevue/image";
import Avatar from "primevue/avatar";
import AvatarGroup from "primevue/avatargroup"; //Optional for grouping
import BlockUI from "primevue/blockui";
import Inplace from "primevue/inplace";
import MeterGroup from "primevue/metergroup";
import Chip from "primevue/chip";
import ProgressBar from "primevue/progressbar";
import ProgressSpinner from "primevue/progressspinner";
import Skeleton from "primevue/skeleton";
import Tag from "primevue/tag";
import Editor from "primevue/editor";
import Badge from "primevue/badge";

export default (app) => {
    // Directives
    app.directive("tooltip", Tooltip);

    // Form Input Components
    app.component("InputText", InputText);
    app.component("InputMask", InputMask);
    app.component("Password", Password);
    app.component("InputNumber", InputNumber);
    app.component("InputSwitch", InputSwitch);
    app.component("InputOtp", InputOtp);
    app.component("Textarea", Textarea);
    app.component("Calendar", Calendar);
    app.component("AutoComplete", AutoComplete);
    app.component("CascadeSelect", CascadeSelect);
    app.component("Dropdown", Dropdown);
    app.component("MultiSelect", MultiSelect);
    app.component("Listbox", Listbox);
    app.component("TreeSelect", TreeSelect);
    app.component("SelectButton", SelectButton);
    app.component("ToggleButton", ToggleButton);
    app.component("Checkbox", Checkbox);
    app.component("TriStateCheckbox", TriStateCheckbox);
    app.component("RadioButton", RadioButton);
    app.component("Rating", Rating);
    app.component("Slider", Slider);
    app.component("Knob", Knob);
    app.component("ColorPicker", ColorPicker);
    app.component("Chips", Chips);
    app.component("FloatLabel", FloatLabel);
    app.component("IconField", IconField);
    app.component("InputIcon", InputIcon);
    app.component("InputGroup", InputGroup);
    app.component("InputGroupAddon", InputGroupAddon);

    // Button Components
    app.component("Button", Button);
    app.component("SplitButton", SplitButton);
    app.component("SpeedDial", SpeedDial);

    // Data Display Components
    app.component("DataTable", DataTable);
    app.component("Column", Column);
    app.component("ColumnGroup", ColumnGroup);
    app.component("Row", Row);
    app.component("DataView", DataView);
    app.component("DataViewLayoutOptions", DataViewLayoutOptions);
    app.component("TreeTable", TreeTable);
    app.component("Tree", Tree);
    app.component("OrderList", OrderList);
    app.component("PickList", PickList);
    app.component("OrganizationChart", OrganizationChart);
    app.component("Timeline", Timeline);
    app.component("VirtualScroller", VirtualScroller);
    app.component("Paginator", Paginator);

    // Panel Components
    app.component("Panel", Panel);
    app.component("Card", Card);
    app.component("Fieldset", Fieldset);
    app.component("Accordion", Accordion);
    app.component("AccordionTab", AccordionTab);
    app.component("TabView", TabView);
    app.component("TabPanel", TabPanel);
    app.component("Stepper", Stepper);
    app.component("StepperPanel", StepperPanel);
    app.component("Splitter", Splitter);
    app.component("SplitterPanel", SplitterPanel);
    app.component("ScrollPanel", ScrollPanel);
    app.component("Divider", Divider);
    app.component("DeferredContent", DeferredContent);

    // Overlay Components
    app.component("Dialog", Dialog);
    app.component("DynamicDialog", DynamicDialog);
    app.component("Sidebar", Sidebar);
    app.component("OverlayPanel", OverlayPanel);
    app.component("ConfirmDialog", ConfirmDialog);
    app.component("ConfirmPopup", ConfirmPopup);

    // Menu Components
    app.component("Menu", Menu);
    app.component("Menubar", Menubar);
    app.component("MegaMenu", MegaMenu);
    app.component("ContextMenu", ContextMenu);
    app.component("TieredMenu", TieredMenu);
    app.component("Dock", Dock);
    app.component("TabMenu", TabMenu);
    app.component("Steps", Steps);
    app.component("Breadcrumb", Breadcrumb);

    // File Upload
    app.component("FileUpload", FileUpload);

    // Message Components
    app.component("Toast", Toast);
    app.component("Message", Message);
    app.component("InlineMessage", InlineMessage);

    // Media Components
    app.component("Image", Image);
    app.component("Avatar", Avatar);
    app.component("AvatarGroup", AvatarGroup);
    app.component("Carousel", Carousel);
    app.component("Galleria", Galleria);

    // Misc Components
    app.component("Editor", Editor);
    app.component("Toolbar", Toolbar);
    app.component("ProgressBar", ProgressBar);
    app.component("ProgressSpinner", ProgressSpinner);
    app.component("Skeleton", Skeleton);
    app.component("Chip", Chip);
    app.component("Tag", Tag);
    app.component("Badge", Badge);
    app.component("MeterGroup", MeterGroup);
    app.component("BlockUI", BlockUI);
    app.component("Inplace", Inplace);
};
