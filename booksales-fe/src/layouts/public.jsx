import { Outlet } from "react-router-dom";
import Footer from "../components/footer";
import Navbar from "../components/navbar";
import Testimonial from "../components/testimonial";

export default function PublicLayout(){
  return(
    <>
    <Navbar/>
    <Outlet/>
    <Footer/>
    
    </>
  )
}