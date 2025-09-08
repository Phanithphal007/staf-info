<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
      <link rel="stylesheet" href="../output.css">
</head>
<body>
    <div class=" w-full h-screen relative">
        <div class=" w-full flex justify-center relative">
        <div class=" border p-[10px mt-[10px] p-[10px] rounded-[10px] shadow-2xl">
            <div class=" my-[10px] flex justify-end">
                <button  id="add_new" class=" bg-blue-600 rounded-[8px] p-[5px]  text-amber-50">Add New+</button>
            </div>
            <table class=" table w-[800px]  border border-gray-950  text-center ">
                <thead>
                    <tr class=" bg-amber-300">
                        <th class="px-2 py-4">ID</th>
                        <th class="px-2 py-4">Username</th>
                        <th>Gender</th>
                        <th>Email</th>
                        <th>Phone Number</th>
                        <th>Province</th>
                        <th>Posssition</th>
                        <th>Image</th>
                        
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>



    <div class="w-full   flex flex-row justify-center mt-[30px]  absolute top-0">
         <div   id="input_info" class="   hidden bg-amber-200 w-[700px]  border shadow-2xl  p-[10px] border-black rounded-[8px]  ">
            <div class=" flex justify-center-safe text-[20px] font-bold"><h2>Staff Information</h2></div>
            
            <div class=" mt-[10px]">
                <label for="">Username</label>
                <input class=" w-[100%] p-[10px] border border-black rounded-[10px]" type="text" placeholder=" Enter name">
            </div>
            <div>
                <label for="">Gender</label>
                <select name="gender" id="" class=" w-[100%]  p-[10px] border rounded-[5px] selection:bg-green-100">
                        <option value="Male">Male</option>
                        <option value="femel">Male</option>
                        <option value="other">Other</option>
                </select>
            </div>
            <div >
                <label for="">Email</label>
                <input type="email" class=" w-[100%] border p-[10px]  rounded-[10px] " placeholder="Email">
            </div>
            <div >
                <label for="">Phone Number</label>
                <input type="number" class=" w-[100%] border p-[10px]  rounded-[10px] " placeholder="Phone">
            </div>
            <div class=" pt-[10px]">
                <label for="">Choose a province</label>
                <select id="province" name="province"
                    class=" w-[100%]  rounded-[10px] block w-fullrounded-md border border-gray-300 bg-white
                            px-3 py-2 pr-10 text-base leading-6 focus:border-blue-500 focus:outline-none
                            focus:ring-1 focus:ring-blue-500
                            ">
                    <option value="phnom-penh">Phnom Penh</option>
                    <option value="banteay-meanchey">Banteay Meanchey</option>
                    <option value="battambang">Battambang</option>
                    <option value="kampong-cham">Kampong Cham</option>
                    <option value="kampong-chhnang">Kampong Chhnang</option>
                    <option value="kampong-speu">Kampong Speu</option>
                    <option value="kampong-thom">Kampong Thom</option>
                    <option value="kampot">Kampot</option>
                    <option value="kandal">Kandal</option>
                    <option value="kep">Kep</option>
                    <option value="koh-kong">Koh Kong</option>
                    <option value="kratie">Kratie</option>
                    <option value="mondulkiri">Mondulkiri</option>
                    <option value="oddar-meanchey">Oddar Meanchey</option>
                    <option value="pailin">Pailin</option>
                    <option value="preah-sihanouk">Preah Sihanouk (Sihanoukville)</option>
                    <option value="preah-vihear">Preah Vihear</option>
                    <option value="prey-veng">Prey Veng</option>
                    <option value="pursat">Pursat</option>
                    <option value="ratanakiri">Ratanakiri</option>
                    <option value="siem-reap">Siem Reap</option>
                    <option value="stung-treng">Stung Treng</option>
                    <option value="svay-rieng">Svay Rieng</option>
                    <option value="takeo">Takeo</option>
                    <option value="tbong-khmum">Tbong Khmum</option>
                    </select>

            </div>
            <div>
                <label for="">Possition</label>
                <select name="possition" id="" class=" w-[100%] p-[10px] border rounded-[8px]">
                    <option value="web_front_end">Web Front End</option>
                    <option value="back_front_end">Back End</option>
                    <option value="graphic_design">Graphic Design</option>
                    <option value="Cyber Security">Cyber Security</option>
                </select>
            </div>
            <div class=" w-full flex justify-end ">
                <button id="cancel" class=" w-[70px] p-[10px] bg-red-500  rounded-[8px] mt-[10px]">Cancel</button>
            </div>
         </div>
    </div>
    </div>
</body>
<script>
    const addNew = document.getElementById("add_new");
    const Dasbord =document.getElementById("input_info");
    const Cancel =document.getElementById("cancel");
    addNew.addEventListener('click',()=>{
        Dasbord.classList.remove("hidden");
    })
    Cancel.addEventListener('click',()=>{
        Dasbord.classList.add("hidden");
    })
</script>
</html>